<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends BaseUuidModel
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
            'transaction_id'    => 'required|uuid|exists:transactions,id',
            'product_id'        => 'required|uuid|exists:products,id',
            'quantity'          => 'required|integer',
            'price'             => 'required|integer',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }


    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
