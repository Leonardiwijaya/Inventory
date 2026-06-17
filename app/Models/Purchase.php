<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function ($purchase) {
            $purchase->purchaseDetails->each(function ($purchaseDetail) {
                $purchaseDetail->delete();
            });
        });
    }

    public function getRules(): array
    {
        return [
            'invoice_number'    => 'required|string',
            'supplier_id'       => 'nullable|uuid|exists:suppliers,id',
            'user_id'           => 'required|uuid|exists:users,id',
            'total_price'       => 'required|integer',
        ];
    }

    public function purchaseDetails(): HasMany
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
