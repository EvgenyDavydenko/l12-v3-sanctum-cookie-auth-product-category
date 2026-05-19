<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Models\Product;

class ProductDeleteController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function __invoke(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Товар успешно удалён',
        ]);
    }
}
