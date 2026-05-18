<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Category;
use App\Http\Resources\CategoryResource;

class CategoryIndexController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $categories = Category::all();

        return response()->json(
            CategoryResource::collection($categories),
        );
    }
}
