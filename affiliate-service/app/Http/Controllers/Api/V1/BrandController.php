<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanBrandRequest;
use App\Http\Requests\PerbaruiBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    // Menampilkan daftar brand.
    public function index(Request $request)
    {
        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        $brands = Brand::query()
            ->orderBy('name')
            ->paginate($perPage);

        return BrandResource::collection($brands);
    }

    // Membuat brand baru.
    public function store(SimpanBrandRequest $request)
    {
        $brand = Brand::create($request->validated());

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail brand.
    public function show(Brand $brand)
    {
        return new BrandResource($brand);
    }

    // Memperbarui data brand.
    public function update(
        PerbaruiBrandRequest $request,
        Brand $brand
    ) {
        $brand->update($request->validated());

        return new BrandResource($brand->refresh());
    }
}
