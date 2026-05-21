<?php

namespace App\Http\Resources;

use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'in_stock' => $this->in_stock,
            'rating' => $this->rating,
            'category' => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
            ],

            'created_at' => $this->created_at
                ? Carbon::parse($this->created_at)->translatedFormat('d F Y H:i')
                : null,

            'updated_at' => $this->updated_at
                ? Carbon::parse($this->updated_at)->translatedFormat('d F Y H:i')
                : null,
        ];
    }
}
