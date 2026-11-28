<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Pencarian nama produk atau SKU.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter kategori.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter status produk.
        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        // Filter kondisi stok.
        if ($request->stock === 'low') {
            $query->where('stock', '<=', 5)
                ->where('stock', '>', 0);
        } elseif ($request->stock === 'available') {
            $query->where('stock', '>', 5);
        } elseif ($request->stock === 'empty') {
            $query->where('stock', 0);
        }

        $products = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'weight' => ['required', 'integer', 'min:1', 'max:100000'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = DB::transaction(function () use ($data) {
            $product = Product::create($data);

            ActivityLogger::log(
                category: 'product',
                action: 'created',
                description: "Produk {$product->name} berhasil ditambahkan.",
                subject: $product,
                properties: [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => (float) $product->price,
                    'stock' => $product->stock,
                    'is_active' => $product->is_active,
                ],
            );

            if ($product->stock > 0) {
                ActivityLogger::log(
                    category: 'stock',
                    action: 'initial_stock',
                    description: "Stok awal produk {$product->name} ditetapkan sebanyak {$product->stock} unit.",
                    subject: $product,
                    properties: [
                        'old_stock' => 0,
                        'new_stock' => $product->stock,
                        'difference' => $product->stock,
                    ],
                );
            }

            return $product;
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'weight' => ['required', 'integer', 'min:1', 'max:100000'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(
            $data['name'],
            $product->id
        );

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $oldValues = [
            'name' => $product->name,
            'sku' => $product->sku,
            'category_id' => $product->category_id,
            'price' => (float) $product->price,
            'stock' => $product->stock,
            'is_active' => $product->is_active,
            'is_featured' => $product->is_featured,
        ];

        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        try {
            DB::transaction(function () use (
                $product,
                $data,
                $oldValues
            ) {
                $product->update($data);
                $product->refresh();

                $newValues = [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'category_id' => $product->category_id,
                    'price' => (float) $product->price,
                    'stock' => $product->stock,
                    'is_active' => $product->is_active,
                    'is_featured' => $product->is_featured,
                ];

                $changes = [];

                foreach ($newValues as $field => $value) {
                    if ($oldValues[$field] != $value) {
                        $changes[$field] = [
                            'old' => $oldValues[$field],
                            'new' => $value,
                        ];
                    }
                }

                if ($changes !== []) {
                    ActivityLogger::log(
                        category: 'product',
                        action: 'updated',
                        description: "Informasi produk {$product->name} diperbarui.",
                        subject: $product,
                        properties: [
                            'changes' => $changes,
                        ],
                    );
                }

                if ($oldValues['stock'] !== $product->stock) {
                    ActivityLogger::log(
                        category: 'stock',
                        action: 'adjusted',
                        description: "Stok produk {$product->name} berubah dari {$oldValues['stock']} menjadi {$product->stock} unit.",
                        subject: $product,
                        properties: [
                            'old_stock' => $oldValues['stock'],
                            'new_stock' => $product->stock,
                            'difference' => $product->stock - $oldValues['stock'],
                        ],
                    );
                }
            });
        } catch (\Throwable $exception) {
            // Hapus gambar baru jika penyimpanan database gagal.
            if (
                isset($data['image'])
                && $data['image'] !== $oldImage
            ) {
                Storage::disk('public')->delete($data['image']);
            }

            throw $exception;
        }

        // Hapus gambar lama setelah perubahan berhasil disimpan.
        if (
            $request->hasFile('image')
            && $oldImage
            && $oldImage !== $product->fresh()->image
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $productName = $product->name;
        $productSku = $product->sku;
        $productImage = $product->image;
        $productId = $product->id;

        DB::transaction(function () use (
            $product,
            $productName,
            $productSku,
            $productId
        ) {
            ActivityLogger::log(
                category: 'product',
                action: 'deleted',
                description: "Produk {$productName} berhasil dihapus.",
                properties: [
                    'product_id' => $productId,
                    'name' => $productName,
                    'sku' => $productSku,
                ],
            );

            $product->delete();
        });

        if ($productImage) {
            Storage::disk('public')->delete($productImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function uniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($name);
        $slug = $base;
        $number = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $base . '-' . $number++;
        }

        return $slug;
    }
}