<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'details',
    ];

    protected $attributes = [
        'details' => [],
    ];

    protected $casts = [
        // 'details' => 'array',
    ];

    public function getRules(): array
    {
        return [
            'name'      => 'required|string',
            'image'     => 'nullable|string',
            'details'   => 'nullable|array',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
