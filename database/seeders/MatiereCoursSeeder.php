<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matiere;
use App\Models\Cours;

class MatiereCoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insertion des matières
        Matiere::insert([
            [
                'nom' => 'Mathématiques',
                'code' => 'MATH101',
                'description' => 'Cours de mathématiques de base',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Physique',
                'code' => 'PHYS101',
                'description' => 'Cours de physique générale',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Informatique',
                'code' => 'INFO101',
                'description' => 'Cours d’introduction à l’informatique',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Récupérer les matières fraîchement insérées
        $math = Matiere::where('nom', 'Mathématiques')->first();
        $phys = Matiere::where('nom', 'Physique')->first();
        $info = Matiere::where('nom', 'Informatique')->first();

        // Insertion des cours liés aux matières
        Cours::insert([
            // Cours pour Mathématiques
            [
                'matiere_id' => $math->id,
                'nom_cours' => 'Algèbre',
                'description' => 'Cours d’algèbre',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'matiere_id' => $math->id,
                'nom_cours' => 'Géométrie',
                'description' => 'Cours de géométrie',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Cours pour Physique
            [
                'matiere_id' => $phys->id,
                'nom_cours' => 'Mécanique',
                'description' => 'Cours de mécanique',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'matiere_id' => $phys->id,
                'nom_cours' => 'Optique',
                'description' => 'Cours d’optique',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Cours pour Informatique
            [
                'matiere_id' => $info->id,
                'nom_cours' => 'Programmation',
                'description' => 'Cours de programmation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'matiere_id' => $info->id,
                'nom_cours' => 'Réseaux',
                'description' => 'Cours de réseaux informatiques',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
