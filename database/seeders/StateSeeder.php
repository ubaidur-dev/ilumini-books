<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = json_decode(file_get_contents(__DIR__ . '/data/states.json'), true);

        $now = now();
        $rows = array_map(fn (array $s) => [
            'id' => $s['id'],
            'name' => $s['name'],
            'country_id' => $s['country_id'],
            'country_code' => $s['country_code'],
            'state_code' => $s['iso2'],
            'latitude' => $s['latitude'],
            'longitude' => $s['longitude'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $states);

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('states')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' states.');
    }
}
