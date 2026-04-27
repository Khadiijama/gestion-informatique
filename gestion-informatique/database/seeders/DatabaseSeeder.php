<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Importer automatiquement les fichiers CSV depuis database/data/
        $this->call(CsvEquipmentSeeder::class);

        // Données de démonstration supplémentaires
        $this->call(EquipmentSeeder::class);
    }
}
