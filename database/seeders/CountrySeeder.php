<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = json_decode(file_get_contents(__DIR__ . '/data/countries.json'), true);

        $now = now();
        $rows = array_map(fn (array $c) => [
            'id' => $c['id'],
            'name' => $c['name'],
            'iso2' => $c['iso2'],
            'iso3' => $c['iso3'],
            'phonecode' => $c['phonecode'],
            'capital' => $c['capital'],
            'currency' => $c['currency'],
            'currency_name' => $c['currency_name'],
            'currency_symbol' => $c['currency_symbol'],
            'native' => $c['native'],
            'region' => $c['region'],
            'subregion' => $c['subregion'],
            'emoji' => $c['emoji'],
            'latitude' => $c['latitude'],
            'longitude' => $c['longitude'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $countries);

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('countries')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' countries.');
    }
}
