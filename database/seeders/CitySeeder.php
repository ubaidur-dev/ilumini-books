<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = json_decode(file_get_contents(__DIR__ . '/data/cities.json'), true);

        $now = now();
        $rows = array_map(fn (array $c) => [
            'id' => $c['id'],
            'name' => $c['name'],
            'state_id' => $c['state_id'],
            'country_id' => $c['country_id'],
            'latitude' => $c['latitude'],
            'longitude' => $c['longitude'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $cities);

        foreach (array_chunk($rows, 1000) as $chunk) {
            DB::table('cities')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' cities.');
    }
}
