<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\MidtransPaymentController;
use App\Http\Controllers\MidtransWebhookController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SalesReportController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA TOKO
|--------------------------------------------------------------------------
*/

Route::get('/', function (Request $request) {
    $query = Product::with('category')
        ->where('is_active', true)
        ->where('stock', '>', 0);

    // Pencarian produk.
    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // Filter kategori.
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    $products = $query
        ->latest()
        ->paginate(12)
        ->withQueryString();

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('store.index', compact(
        'products',
        'categories'
    ));
})->name('home');


/*
|--------------------------------------------------------------------------
| DETAIL PRODUK
|--------------------------------------------------------------------------
*/

Route::get('/produk/{slug}', function (string $slug) {
    $product = Product::with('category')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('store.products.show', compact('product'));
})->name('store.products.show');


/*
|--------------------------------------------------------------------------
| KERANJANG BELANJA
|--------------------------------------------------------------------------
*/

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/keranjang/perbarui/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');


/*
|--------------------------------------------------------------------------
| NOTIFIKASI PEMBAYARAN MIDTRANS
|--------------------------------------------------------------------------
| Endpoint webhook digunakan Midtrans untuk mengirim status transaksi.
| Endpoint ini tidak memakai middleware auth karena dipanggil server Midtrans.
| Signature wajib diverifikasi di MidtransWebhookController.
|--------------------------------------------------------------------------
*/

Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle',
])->name('midtrans.notification');


/*
|--------------------------------------------------------------------------
| FITUR PELANGGAN
|--------------------------------------------------------------------------
| Semua route di bawah memerlukan autentikasi.
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ALAMAT PENGIRIMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/alamat', [
        CustomerAddressController::class,
        'edit',
    ])->name('customer.address.edit');

    Route::patch('/alamat', [
        CustomerAddressController::class,
        'update',
    ])->name('customer.address.update');


Route::get('/alamat/wilayah/provinsi', [
    CustomerAddressController::class,
    'provinces',
])->name('customer.address.provinces');

Route::get('/alamat/wilayah/kabupaten/{provinceCode}', [
    CustomerAddressController::class,
    'regencies',
])->name('customer.address.regencies');

Route::get('/alamat/wilayah/kecamatan/{regencyCode}', [
    CustomerAddressController::class,
    'districts',
])->name('customer.address.districts');

Route::get('/alamat/wilayah/kelurahan/{districtCode}', [
    CustomerAddressController::class,
    'villages',
])->name('customer.address.villages');



    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', [
        CheckoutController::class,
        'index',
    ])->name('checkout.index');

    Route::post('/checkout', [
        CheckoutController::class,
        'store',
    ])->name('checkout.store');

    Route::post('/checkout/shipping-options', [
    CheckoutController::class,
    'shippingOptions',
])->name('checkout.shipping-options');


    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN MIDTRANS
    |--------------------------------------------------------------------------
    */

    Route::post('/pesanan/{orderNumber}/pembayaran/midtrans', [
        MidtransPaymentController::class,
        'create',
    ])->name('payment.midtrans.create');


    /*
    |--------------------------------------------------------------------------
    | DETAIL PESANAN DAN RIWAYAT
    |--------------------------------------------------------------------------
    */

    Route::get('/pesanan/{orderNumber}', [
        CheckoutController::class,
        'success',
    ])->name('checkout.success');

    Route::get('/riwayat-pesanan', [
        CustomerOrderController::class,
        'index',
    ])->name('customer.orders.index');

    Route::get('/riwayat-pesanan/{orderNumber}', [
        CustomerOrderController::class,
        'show',
    ])->name('customer.orders.show');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PENGGUNA
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PENGELOLAAN PROFIL
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD DAN MANAJEMEN ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {
            $totalOrders = Order::count();

            $pendingOrders = Order::where('status', 'pending')
                ->count();

            $unpaidOrders = Order::where('payment_status', 'unpaid')
                ->count();

            return view('admin.dashboard', compact(
                'totalOrders',
                'pendingOrders',
                'unpaidOrders'
            ));
        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KATEGORI DAN PRODUK
        |--------------------------------------------------------------------------
        */

        Route::resource('categories', CategoryController::class);

        Route::resource('products', ProductController::class);


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PESANAN
        |--------------------------------------------------------------------------
        */

        Route::get('/orders', [
            OrderController::class,
            'index',
        ])->name('orders.index');

        Route::get('/orders/{order}', [
            OrderController::class,
            'show',
        ])->name('orders.show');

        Route::patch('/orders/{order}', [
            OrderController::class,
            'update',
        ])->name('orders.update');

        Route::patch('/orders/{order}/payment', [
            PaymentController::class,
            'update',
        ])->name('orders.payment.update');


        /*
        |--------------------------------------------------------------------------
        | LOG AKTIVITAS
        |--------------------------------------------------------------------------
        */

        Route::get('/activity-logs', [
            ActivityLogController::class,
            'index',
        ])->name('activity-logs.index');


        /*
        |--------------------------------------------------------------------------
        | DATA PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/customers', [
            CustomerController::class,
            'index',
        ])->name('customers.index');

        Route::get('/customers/{customer}', [
            CustomerController::class,
            'show',
        ])->name('customers.show');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PENJUALAN
        |--------------------------------------------------------------------------
        */

        Route::get('/sales-reports', [
            SalesReportController::class,
            'index',
        ])->name('sales-reports.index');

        Route::get('/sales-reports/pdf', [
            SalesReportController::class,
            'exportPdf',
        ])->name('sales-reports.pdf');
    });


/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';