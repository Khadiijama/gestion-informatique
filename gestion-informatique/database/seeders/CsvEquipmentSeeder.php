<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;
use App\Models\Affectation;
use App\Models\Utilisateur;

class CsvEquipmentSeeder extends Seeder
{
    /**
     * Importe automatiquement tous les fichiers CSV du dossier database/data/
     * dans la base de données. Plus besoin de cliquer sur "Importer CSV" !
     *
     * Pour ajouter des données :
     *   1. Placez votre fichier .csv dans le dossier database/data/
     *   2. Lancez : php artisan migrate:fresh --seed
     *   ou juste : php artisan db:seed --class=CsvEquipmentSeeder
     */
    public function run(): void
    {
        $dataPath = database_path('data');

        if (!is_dir($dataPath)) {
            $this->command->warn("⚠ Le dossier database/data/ n'existe pas. Aucun CSV à importer.");
            return;
        }

        // Trouver tous les fichiers CSV dans database/data/
        $csvFiles = glob($dataPath . '/*.csv');

        if (empty($csvFiles)) {
            $this->command->warn("⚠ Aucun fichier CSV trouvé dans database/data/. Placez vos fichiers .csv dans ce dossier.");
            return;
        }

        $totalImported = 0;

        foreach ($csvFiles as $csvFile) {
            $fileName = basename($csvFile);
            $this->command->info("📄 Importation de : $fileName");

            $imported = $this->importFile($csvFile);
            $totalImported += $imported;

            $this->command->info("   ✅ $imported équipements importés depuis $fileName");
        }

        $this->command->info("🎉 Total : $totalImported équipements importés avec succès !");
    }

    private function importFile(string $filePath): int
    {
        // Lire le contenu du fichier
        $fileContent = file_get_contents($filePath);

        // Convertir en UTF-8 si nécessaire (fichiers Excel Windows)
        if (!mb_check_encoding($fileContent, 'UTF-8')) {
            $fileContent = mb_convert_encoding($fileContent, 'UTF-8', 'ISO-8859-1');
        }

        // Séparer par lignes
        $lines = preg_split('/\r\n|\r|\n/', trim($fileContent));

        // Détecter le séparateur (; ou ,)
        $separator = ',';
        if (isset($lines[0]) && strpos($lines[0], ';') !== false) {
            $separator = ';';
        }

        // Parser le CSV
        $data = [];
        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $data[] = str_getcsv($line, $separator);
        }

        if (count($data) < 2) {
            $this->command->warn("   ⚠ Fichier vide ou mal formaté, ignoré.");
            return 0;
        }

        // Retirer la ligne d'entêtes
        $header = array_shift($data);
        // Nettoyer BOM si présent
        $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);

        $imported = 0;

        foreach ($data as $row) {
            // Ignorer les lignes vides
            if (empty(trim($row[0] ?? '')) && empty(trim($row[3] ?? ''))) {
                continue;
            }

            // Mapping CSV :
            // 0: Type/Désignation, 1: Marque, 2: Modèle, 3: Code ONEE, 4: N° Série,
            // 5: Matricule, 6: Unité/Entité, 7: Localité, 8: Utilisateur, 9: Remarque

            // Vérifier si l'équipement existe déjà (par code_onee + numero_serie)
            $codeOnee = trim($row[3] ?? '');
            $numeroSerie = trim($row[4] ?? '');

            $existingEquipment = null;
            if (!empty($codeOnee)) {
                $existingEquipment = Equipment::where('code_onee', $codeOnee)->first();
            }
            if (!$existingEquipment && !empty($numeroSerie)) {
                $existingEquipment = Equipment::where('numero_serie', $numeroSerie)->first();
            }

            // Ne pas créer de doublon
            if ($existingEquipment) {
                continue;
            }

            $equipment = Equipment::create([
                'designation'   => trim($row[0] ?? ''),
                'marque'        => trim($row[1] ?? ''),
                'modele'        => trim($row[2] ?? ''),
                'code_onee'     => $codeOnee,
                'numero_serie'  => $numeroSerie,
                'statut'        => 'En service',
                'remarque'      => trim($row[9] ?? ''),
            ]);

            // Créer l'affectation si des infos utilisateur existent
            $matricule       = trim($row[5] ?? '');
            $entite          = trim($row[6] ?? '');
            $localite        = trim($row[7] ?? '');
            $nom_utilisateur = trim($row[8] ?? '');

            if (!empty($nom_utilisateur) || !empty($entite) || !empty($localite)) {
                $user_id = null;
                if (!empty($nom_utilisateur)) {
                    $user = Utilisateur::firstOrCreate(
                        ['nom' => $nom_utilisateur],
                        ['prenom' => '', 'service' => $entite ?? '', 'telephone' => '', 'email' => '']
                    );
                    $user_id = $user->id;
                }

                Affectation::create([
                    'equipment_id'    => $equipment->id,
                    'utilisateur_id'  => $user_id,
                    'nom_utilisateur' => $nom_utilisateur,
                    'matricule'       => $matricule,
                    'entite'          => $entite,
                    'localite'        => $localite,
                    'date_affectation'=> now(),
                ]);
            }

            $imported++;
        }

        return $imported;
    }
}
