<?php

namespace App\Services;

use App\Http\Requests\BrandStoreRequest;
use App\Http\Requests\BrandUpdateRequest;
use App\Models\Brand;

class BrandService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}

    public function list()
    {
        return Brand::paginate();
    }

    public function store(BrandStoreRequest $request)
    {
        return Brand::create($request->validated());   
    }

    public function update(BrandUpdateRequest $request, Brand $brand)
    {   
        $brand->update($request->validated());
        return $brand;
    }

    public function destroy(Brand $brand)
    {
        return $brand->delete();
    }
}
