<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Purchase::factory()
            ->count(10)
            ->has(
                PurchaseDetail::factory()->count(rand(1,5)),
                'purchaseDetails'
            )
            ->create();
    }
}
