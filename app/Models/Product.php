<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
      'name', 'category_id', 'image', 'code', 'details', 'stock', 'purchase_price', 'selling_price'
    ];

    protected $casts = [
        'details' => 'array',
    ];

    protected $attributes = [
        'details' => '[]',
    ];

    public function getRules(): array
    {
        return [
            'name'              => 'required|string',
            'category_id'       => 'required|exists:categories,id',
            'image'             => 'required|string',
            'code'              => 'nullable|string',
            'details'           => 'nullable|array',
            'stock'             => 'required|integer',
            'purchase_price'    => 'required|integer',
            'selling_price'     => 'required|integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
