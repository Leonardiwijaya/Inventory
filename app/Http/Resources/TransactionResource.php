<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'customer'              => new CustomerResource($this->whenLoaded('customer')),
            'user'                  => new UserResource($this->whenLoaded('user')),
            'transaction_details'   => TransactionDetailResource::collection($this->whenLoaded('transactionDetails')),
            'created_at'            => $this->created_at,
            'updated_at'            => $this->updated_at,
        ];
    }
}
