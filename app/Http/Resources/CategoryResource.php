<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'category_id'       => new CategoryResource($this->whenLoaded('category')),
            'image'             => $this->image,
            'code'              => $this->code,
            'details'           => $this->details,
            'stock'             => $this->stock,
            'purchase_price'    => $this->purchase_price,
            'selling_price'     => $this->selling_price,
        ];
    }
}
