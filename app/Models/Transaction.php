<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function ($transaction) {
            $transaction->transactionDetails->each(function ($transactionDetail) {
                $transactionDetail->delete();
            });
        });
    }

    public function getRules(): array
    {
        return [
            'invoice_number'    => 'required|string',
            'customer_id'       => 'nullable|uuid|exists:customers,id',
            'user_id'           => 'required|uuid|exists:users,id',
            'total_price'       => 'required|integer',
        ];
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
