<?php

namespace App\Models;

use App\Models\Abstract\BaseUuidModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends BaseUuidModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    public function getRules(): array
    {
        return [
            'name'      => 'required|string',
            'phone'     => 'nullable|string',
            'address'   => 'nullable|string',
        ];
    }
}
