<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    /**
     * Daftar produk dengan pencarian (whereLike) dan pagination (khusus admin).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function ($inner) use ($term): void {
                    $inner->whereLike('name', $term)
                        ->orWhereLike('category', $term)
                        ->orWhereLike('slug', $term);
                });
            })
            ->orderBy('name')
            ->paginate(4)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    /**
     * Formulir tambah produk.
     */
    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('admin.products.create', [
            'product' => new Product([
                'status' => Product::STATUS_AVAILABLE,
                'stock' => 0,
            ]),
            'categories' => Product::CATEGORIES,
            'statuses' => Product::STATUSES,
        ]);
    }

    /**
     * Simpan produk baru beserta gambarnya ke disk Storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $data = $request->validated();
        $image = $request->file('image');

        if ($image !== null) {
            $data['image'] = $image->store('products', Product::imageDisk());
        }

        try {
            $product = Product::query()->create($data);
        } catch (Throwable $exception) {
            if (isset($data['image'])) {
                Storage::disk(Product::imageDisk())->delete($data['image']);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    /**
     * Formulir edit produk.
     */
    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        $categories = array_values(array_unique([...Product::CATEGORIES, $product->category]));

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
            'statuses' => Product::STATUSES,
        ]);
    }

    /**
     * Perbarui produk; gambar lama dihapus dari Storage bila diganti.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $data = $request->validated();
        unset($data['image']);

        $oldImage = $product->image;
        $newImage = null;
        $image = $request->file('image');

        if ($image !== null) {
            $newImage = $image->store('products', Product::imageDisk());
            $data['image'] = $newImage;
        }

        try {
            $product->update($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                Storage::disk(Product::imageDisk())->delete($newImage);
            }

            throw $exception;
        }

        if ($newImage !== null) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus produk beserta gambar tersimpannya.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $name = $product->name;
        $image = $product->image;

        $product->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Produk \"{$name}\" berhasil dihapus.");
    }

    /**
     * Hapus gambar unggahan dari disk Storage; aset desain lama (images/...) tidak disentuh.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['images/', 'http://', 'https://']) || str_contains($path, '..')) {
            return;
        }

        Storage::disk(Product::imageDisk())->delete($path);
    }
}
