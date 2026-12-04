<?php

namespace Database\Seeders;

use App\Enums\TrailDifficultyEnum;
use App\Models\Mountain;
use App\Models\Trail;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class TrailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $mountainIds = Mountain::query()->pluck('id')->all();
        $difficulties = array_column(TrailDifficultyEnum::cases(), 'value');

        foreach (range(1, 40) as $index) {
            Trail::query()
                ->create([
                    'name' => ucfirst($faker->words(3, true)).' Trail',
                    'description' => $faker->realText(200),
                    'difficulty' => $faker->randomElement($difficulties),
                    'recommended_equipment' => $faker->randomElement([
                        'Hiking boots, backpack, water bottle',
                        'Trekking poles, rain jacket, headlamp',
                        'Helmet, harness, gloves, first aid kit',
                        'Warm clothes, map, compass, snacks',
                    ]),
                    'mountain_id' => $faker->randomElement($mountainIds),
                ]);
        }
    }
}
