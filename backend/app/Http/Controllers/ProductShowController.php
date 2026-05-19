<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductShowController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function __invoke(Product $product): JsonResponse
    {
        return response()->json([
            'data' => new ProductResource($product),
        ]);
    }
}
