<?php

namespace App\Http\Resources;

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
            "id" => $this->id,
            "category_id" => [
                "id" => $this->category->id,
                "name" => $this->category->name
            ],
            "name" => $this->name,
            "quantity" => $this->quantity,
            "price" => $this->price,
            "images" => $this->images,
            "description" => $this->description,
        ];
    }
}
