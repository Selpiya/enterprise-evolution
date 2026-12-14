<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanProductRequest;
use App\Http\Requests\PerbaruiProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk.
    public function index(Request $request)
    {
        $filter = $request->validate([
            'brand_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:brands,id',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ]);

        $query = Product::query()
            ->with('brand')
            ->orderBy('name');

        $query->when(
            $filter['brand_id'] ?? null,
            fn ($q, $value) => $q->where('brand_id', $value)
        );

        if (array_key_exists('is_active', $filter)) {
            $query->where(
                'is_active',
                $filter['is_active']
            );
        }

        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        return ProductResource::collection(
            $query->paginate($perPage)
        );
    }

    // Membuat produk baru.
    public function store(SimpanProductRequest $request)
    {
        $product = Product::create(
            $request->validated()
        );

        return (new ProductResource(
            $product->load('brand')
        ))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail produk.
    public function show(Product $product)
    {
        return new ProductResource(
            $product->load('brand')
        );
    }

    // Memperbarui produk.
    public function update(
        PerbaruiProductRequest $request,
        Product $product
    ) {
        $product->update(
            $request->validated()
        );

        return new ProductResource(
            $product->refresh()->load('brand')
        );
    }
}
