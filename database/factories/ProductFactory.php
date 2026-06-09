<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = Category::inRandomOrder()->first();

        return [
            'category_id' => $category->id,
            'name' => $this->randomName($category->name),
            'image' => Str::orderedUuid()->toString(),
            'code' => '',
            'details' => json_encode([
                'weight' => '',
                'size'  => '',
            ]),
            'stock' => fake()->numberBetween(1, 50),
            'purchase_price' => fake()->numberBetween(1, 30)*1000,
            'selling_price' => fake()->numberBetween(1, 30)*1000,
        ];
    }

    public function randomName(string $name): string
    {
        $names = [
            'Ban' => [
                'Michelin Pilot Sport 5',
                'Bridgestone Turanza T005',
                'Dunlop SP Sport LM705',
                'Goodyear Assurance TripleMax',
                'GT Radial Champiro',
            ],

            'Velg' => [
                'Enkei RPF1',
                'BBS CH-R',
                'OZ Racing Ultraleggera',
            ],

            'Oli Mesin' => [
                'Shell Helix Ultra 5W-40',
                'Mobil 1 0W-40',
                'Castrol Magnatec 10W-40',
            ],

            'Filter Oli' => [
                'Toyota Oil Filter 90915',
                'Bosch Oil Filter P3274',
            ],

            'Filter Udara' => [
                'Denso Air Filter',
                'K&N High Flow Air Filter',
            ],

            'Aki' => [
                'GS Astra NS60',
                'Yuasa MF 55D23L',
                'Amaron Hi-Life',
            ],

            'Busi' => [
                'NGK Iridium IX',
                'Denso Iridium Power',
                'Bosch Platinum Spark Plug',
            ],

            'Kampas Rem' => [
                'Brembo Brake Pad',
                'Akebono Brake Pad',
                'Advics Brake Pad',
            ],

            'Cakram Rem' => [
                'Brembo Max Disc',
                'TRW Brake Disc',
            ],

            'Shockbreaker' => [
                'KYB Excel-G',
                'Tokico Shock Absorber',
                'Bilstein B6',
            ],

            'Ball Joint' => [
                '555 Ball Joint',
                'TRW Ball Joint',
            ],

            'Tie Rod' => [
                '555 Tie Rod End',
                'CTR Tie Rod End',
            ],

            'Bearing Roda' => [
                'SKF Wheel Bearing',
                'NSK Wheel Bearing',
            ],

            'Radiator' => [
                'Denso Radiator',
                'Koyorad Aluminum Radiator',
            ],

            'Water Pump' => [
                'Aisin Water Pump',
                'GMB Water Pump',
            ],

            'Timing Belt' => [
                'Gates Timing Belt',
                'Mitsuboshi Timing Belt',
            ],

            'Kopling' => [
                'Exedy Clutch Kit',
                'AISIN Clutch Kit',
            ],

            'Alternator' => [
                'Denso Alternator',
                'Bosch Alternator',
            ],

            'Starter Motor' => [
                'Denso Starter Motor',
                'Mitsuba Starter Motor',
            ],

            'Fuel Pump' => [
                'Denso Fuel Pump',
                'Bosch Fuel Pump',
            ],

            'Injector' => [
                'Denso Fuel Injector',
                'Bosch Fuel Injector',
            ],

            'Lampu Utama' => [
                'Philips X-treme Vision',
                'Osram Night Breaker',
            ],

            'Wiper' => [
                'Bosch Aerotwin',
                'Denso Hybrid Wiper',
            ],

            'Spion' => [
                'Toyota Genuine Mirror',
                'Honda Genuine Mirror',
            ],
        ];

        return fake()->randomElement($names[$name] ?? ['']);
    }
}
