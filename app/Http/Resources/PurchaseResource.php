<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'invoice_number'        => $this->invoice_number,
            'total_price'           => $this->total_price,
            'supplier'              => new SupplierResource($this->whenLoaded('supplier')),
            'user'                  => new UserResource($this->whenLoaded('user')),
            'purchase_details'      => PurchaseDetailResource::collection($this->whenLoaded('purchaseDetails')),
            'created_at'            => $this->created_at,
            'updated_at'            => $this->updated_at,
        ];
    }
}
