<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseDetail extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'price'
    ];

    public function getRules(): array
    {
        return [
            'purchase_id'   => 'required|uuid|exists:purchases,id',
            'product_id'    => 'required|uuid|exists:products,id',
            'quantity'      => 'required|integer',
            'price'         => 'required|integer',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
