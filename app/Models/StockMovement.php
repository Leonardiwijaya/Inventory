<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use App\Models\Common\StockMovementType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
    ];

    public function getRules(): array
    {
        return [
            'product_id'    => 'required|uuid|exists:products,id',
            'user_id'       => 'required|uuid|exists:users,id',
            'type'          => ['required', 'string', new EnumValue(StockMovementType::class)],
            'quantity'      => 'required|integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
