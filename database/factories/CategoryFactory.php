<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->randomName(),
            'image' => Str::orderedUuid()->toString(),
            'details' => json_encode([
                'description' => '',
                'used_for' => '',
            ]),
        ];
    }

    private function randomName(): string
    {
        return fake()->randomElement([
            'Ban',
            'Velg',
            'Oli Mesin',
            'Filter Oli',
            'Filter Udara',
            'Aki',
            'Busi',
            'Kampas Rem',
            'Cakram Rem',
            'Shockbreaker',
            'Ball Joint',
            'Tie Rod',
            'Bearing Roda',
            'Radiator',
            'Water Pump',
            'Timing Belt',
            'Kopling',
            'Alternator',
            'Starter Motor',
            'Fuel Pump',
            'Injector',
            'Lampu Utama',
            'Wiper',
            'Spion',
        ]);
    }
}
