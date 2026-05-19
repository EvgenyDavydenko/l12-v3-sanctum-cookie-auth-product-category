<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductUpdateController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function __invoke(ProductUpdateRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return response()->json([
            'message' => 'Товар успешно обновлён',
            'data' => new ProductResource($product->fresh()),
        ]);
    }
}
