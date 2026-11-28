<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\ActivityLogger;
use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $hasShippingAddress = $user->hasShippingAddress();
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $products = Product::whereIn(
            'id',
            array_map('intval', array_keys($cart))
        )
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = collect($cart)
            ->map(function ($cartItem, $productId) use ($products) {
                $product = $products->get((int) $productId);
                $quantity = (int) ($cartItem['quantity'] ?? 0);

                if (!$product || $quantity < 1) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => round(
                        (float) $product->price * $quantity,
                        2
                    ),
                ];
            })
            ->filter()
            ->values();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk di keranjang tidak tersedia.');
        }

        $total = $items->sum('subtotal');

        return view('store.checkout.index', compact(
            'items',
            'total',
            'hasShippingAddress'
        ));
    }

    /**
     * Menghitung pilihan ongkir untuk produk di keranjang.
     */
    public function shippingOptions(Request $request): JsonResponse
    {
        $user = $request->user();
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'message' => 'Keranjang belanja masih kosong.',
            ], 422);
        }

        if (!$user->hasShippingAddress()) {
            return response()->json([
                'message' => 'Lengkapi alamat pengiriman terlebih dahulu.',
                'redirect_url' => route('customer.address.edit'),
            ], 422);
        }

        foreach (['province', 'regency', 'district', 'village'] as $field) {
            if (blank($user->{$field})) {
                return response()->json([
                    'message' => 'Provinsi, kabupaten/kota, kecamatan, dan kelurahan wajib diisi.',
                ], 422);
            }
        }

        $products = Product::whereIn(
            'id',
            array_map('intval', array_keys($cart))
        )
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $totalWeight = 0;

        foreach ($cart as $productId => $cartItem) {
            $product = $products->get((int) $productId);
            $quantity = (int) ($cartItem['quantity'] ?? 0);

            if (
                !$product ||
                $quantity < 1 ||
                $quantity > (int) $product->stock
            ) {
                return response()->json([
                    'message' => 'Ada produk yang tidak tersedia atau stoknya tidak mencukupi.',
                ], 422);
            }

            $weight = (int) $product->weight;

            if ($weight < 1) {
                return response()->json([
                    'message' => "Berat produk {$product->name} belum diisi di katalog.",
                ], 422);
            }

            $totalWeight += $weight * $quantity;
        }

        try {
            $service = app(RajaOngkirService::class);

            $destination = $service->resolveDestination(
                $user->province,
                $user->regency,
                $user->district,
                $user->village
            );

            $options = $service->getShippingOptions(
                (int) $destination['id'],
                max(1, $totalWeight)
            );

            if (empty($options)) {
                return response()->json([
                    'message' => 'Tarif pengiriman belum tersedia. Periksa akses API, kuota, dan layanan kurir.',
                ], 422);
            }

            return response()->json([
                'weight' => $totalWeight,
                'destination' => $destination['label'] ?? '',
                'options' => $options,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Ongkos kirim gagal dihitung. Periksa konfigurasi API dan alamat pengiriman.',
            ], 422);
        }
    }

    /**
     * Membuat pesanan dari checkout.
     *
     * Tarif dikalkulasi ulang di server sebelum pesanan dibuat.
     * Mendukung request JSON untuk alur pembayaran Midtrans.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (!$user->hasShippingAddress()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Alamat pengiriman belum lengkap.',
                    'redirect_url' => route('customer.address.edit'),
                ], 422);
            }

            return redirect()
                ->route('customer.address.edit')
                ->with(
                    'error',
                    'Lengkapi alamat pengiriman sebelum melanjutkan pembayaran.'
                );
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
            'shipping_courier' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9]+$/',
            ],
            'shipping_service' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Keranjang belanja masih kosong.',
                ], 422);
            }

            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        /*
         * Hitung ulang berat berdasarkan data produk di database.
         */
        $productsForShipping = Product::whereIn(
            'id',
            array_map('intval', array_keys($cart))
        )
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $totalWeight = 0;

        foreach ($cart as $productId => $cartItem) {
            $product = $productsForShipping->get((int) $productId);
            $quantity = (int) ($cartItem['quantity'] ?? 0);

            if (
                !$product ||
                $quantity < 1 ||
                $quantity > (int) $product->stock
            ) {
                return $this->checkoutError(
                    $request,
                    'Ada produk yang tidak tersedia atau stoknya tidak mencukupi.',
                    422
                );
            }

            $weight = (int) $product->weight;

            if ($weight < 1) {
                return $this->checkoutError(
                    $request,
                    "Berat produk {$product->name} belum diisi di katalog.",
                    422
                );
            }

            $totalWeight += $weight * $quantity;
        }

        /*
         * Verifikasi pilihan kurir dan tarif melalui API.
         * Harga ongkir dari browser tidak pernah dipercaya.
         */
        try {
            $shippingService = app(RajaOngkirService::class);

            $destination = $shippingService->resolveDestination(
                $user->province,
                $user->regency,
                $user->district,
                $user->village
            );

            $options = $shippingService->getShippingOptions(
                (int) $destination['id'],
                max(1, $totalWeight)
            );

            $selectedOption = collect($options)->first(
                function (array $option) use ($validated) {
                    return strtolower(
                        (string) ($option['courier_code'] ?? '')
                    ) === strtolower($validated['shipping_courier'])
                        && (string) ($option['service'] ?? '')
                            === $validated['shipping_service'];
                }
            );

            if (
                !$selectedOption ||
                !isset($selectedOption['cost']) ||
                !is_numeric($selectedOption['cost']) ||
                (float) $selectedOption['cost'] < 0
            ) {
                return $this->checkoutError(
                    $request,
                    'Pilihan kurir tidak valid atau tarif telah berubah. Silakan hitung ulang ongkir.',
                    422
                );
            }

            $shippingCost = (float) $selectedOption['cost'];
        } catch (Throwable $exception) {
            report($exception);

            return $this->checkoutError(
                $request,
                'Tarif pengiriman gagal diverifikasi. Pesanan belum dibuat.',
                422
            );
        }

        try {
            $order = DB::transaction(function () use (
                $cart,
                $validated,
                $user,
                $shippingCost,
                $totalWeight
            ) {
                $productIds = array_map(
                    'intval',
                    array_keys($cart)
                );

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $orderItems = [];
                $lockedTotalWeight = 0;

                foreach ($cart as $productId => $cartItem) {
                    $product = $products->get((int) $productId);
                    $quantity = (int) ($cartItem['quantity'] ?? 0);

                    if (
                        !$product ||
                        !$product->is_active ||
                        $quantity < 1 ||
                        $quantity > (int) $product->stock
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Ada produk yang tidak tersedia atau stoknya tidak mencukupi. Periksa kembali keranjang.',
                        ]);
                    }

                    $weight = (int) $product->weight;

                    if ($weight < 1) {
                        throw ValidationException::withMessages([
                            'cart' => "Berat produk {$product->name} belum diisi dengan benar.",
                        ]);
                    }

                    $lockedTotalWeight += $weight * $quantity;

                    $itemSubtotal = round(
                        (float) $product->price * $quantity,
                        2
                    );

                    $subtotal += $itemSubtotal;

                    $orderItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                /*
                 * Jika berat berubah selama proses checkout,
                 * batalkan pesanan agar ongkir tidak keliru.
                 */
                if ($lockedTotalWeight !== $totalWeight) {
                    throw ValidationException::withMessages([
                        'shipping' => 'Berat produk berubah. Silakan hitung ulang ongkos kirim.',
                    ]);
                }

                $total = round($subtotal + $shippingCost, 2);

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'RP-'
                        . now()->format('Ymd')
                        . '-'
                        . Str::upper(Str::random(6)),
                    'recipient_name' => $user->recipient_name,
                    'phone' => $user->phone,
                    'shipping_address' => $user->shipping_address,
                    'notes' => $validated['notes'] ?? null,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $total,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);

                foreach ($orderItems as $item) {
                    /** @var Product $product */
                    $product = $item['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $oldStock = (int) $product->stock;

                    $product->decrement(
                        'stock',
                        $item['quantity']
                    );

                    $product->refresh();

                    ActivityLogger::log(
                        category: 'stock',
                        action: 'decreased_by_order',
                        description: "Stok {$product->name} berkurang dari {$oldStock} menjadi {$product->stock} karena pesanan {$order->order_number}.",
                        subject: $product,
                        properties: [
                            'old_stock' => $oldStock,
                            'new_stock' => (int) $product->stock,
                            'difference' => (int) $product->stock - $oldStock,
                            'quantity_ordered' => (int) $item['quantity'],
                            'order_number' => $order->order_number,
                        ]
                    );
                }

                ActivityLogger::log(
                    category: 'order',
                    action: 'created',
                    description: "Pesanan {$order->order_number} berhasil dibuat.",
                    subject: $order,
                    properties: [
                        'order_number' => $order->order_number,
                        'subtotal' => (float) $order->subtotal,
                        'shipping_cost' => (float) $order->shipping_cost,
                        'total' => (float) $order->total,
                        'status' => $order->status,
                        'payment_status' => $order->payment_status,
                        'items_count' => count($orderItems),
                    ]
                );

                return $order;
            });
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validasi pesanan gagal.',
                    'errors' => $exception->errors(),
                ], 422);
            }

            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pesanan belum dapat dibuat. Silakan coba lagi.',
                ], 500);
            }

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pesanan belum dapat dibuat. Silakan coba lagi.'
                );
        }

        /*
         * Hapus keranjang hanya setelah transaksi berhasil.
         */
        session()->forget('cart');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibuat.',
                'order_number' => $order->order_number,
                'subtotal' => (float) $order->subtotal,
                'shipping_cost' => (float) $order->shipping_cost,
                'total' => (float) $order->total,
                'payment_url' => route(
                    'payment.midtrans.create',
                    ['orderNumber' => $order->order_number]
                ),
                'success_url' => route(
                    'checkout.success',
                    ['orderNumber' => $order->order_number]
                ),
            ], 201);
        }

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Mengembalikan error dengan format yang sesuai request.
     */
    private function checkoutError(
        Request $request,
        string $message,
        int $status = 422
    ): JsonResponse|RedirectResponse {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
            ], $status);
        }

        return back()
            ->withInput()
            ->with('error', $message);
    }

    /**
     * Halaman detail pesanan setelah checkout.
     */
    public function success(string $orderNumber): View
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->where('user_id', request()->user()->id)
            ->firstOrFail();

        return view('store.checkout.success', compact('order'));
    }
}