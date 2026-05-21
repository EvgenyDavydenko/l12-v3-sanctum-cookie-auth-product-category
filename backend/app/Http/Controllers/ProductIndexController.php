<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Filters\ProductFilter;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductIndexController extends Controller
{
    public function __invoke(ProductIndexRequest $request, ProductFilter $filter): AnonymousResourceCollection
    {
        $perPage = 8;
        $params = $request->validated();

        $products = Product::with('category')
            ->filter($filter, $params)
            ->paginate($perPage);

        return ProductResource::collection($products);
    }
}
