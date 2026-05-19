<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductStoreController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function __invoke(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        $product->refresh();

        return response()->json([
            'message' => 'Товар успешно создан',
            'data' => new ProductResource($product),
        ], 201);
    }
}
