<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/countries.json');

        if (!File::exists($path)) {
            $this->command->error("countries.json not found at: " . $path);
            $this->command->info("Please create the file and add country data.");
            return;
        }

        $json = File::get($path);
        $items = json_decode($json, true);

        // Verificar si el JSON es válido
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error("Invalid JSON in countries.json: " . json_last_error_msg());
            return;
        }

        if (empty($items)) {
            $this->command->error("No countries found in the JSON file.");
            return;
        }

        $count = 0;
        foreach ($items as $country) {
            Country::updateOrCreate(
                ['name' => $country['name']],
                [
                    'iso2' => $country['iso2'] ?? null,
                    'is_active' => true
                ]
            );
            $count++;
        }

        $this->command->info("✅ {$count} countries seeded successfully.");
    }
}
