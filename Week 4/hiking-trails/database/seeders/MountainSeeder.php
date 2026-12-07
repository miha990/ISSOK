<?php

namespace Database\Seeders;

use App\Models\Mountain;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class MountainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        foreach (range(1, 20) as $index) {
            Mountain::query()
                ->create([
                    'name' => ucfirst($faker->unique()->word).' Mountain',
                ]);
        }
    }
}
