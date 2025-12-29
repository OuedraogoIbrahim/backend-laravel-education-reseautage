<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Formateur;
use App\Models\Structure;
use App\Models\Apprenant;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Inscription;
use App\Models\Avis;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Créer l'admin
        $admin = User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@gmail.com',
            'phone' => '70000000',
            'password' => Hash::make('password01'),
            'role' => 'admin',
            'is_active' => true,
            'is_verified' => true,
        ]);

        // 2. Créer des formateurs
        $formateur1 = User::create([
            'name' => 'Jean Ouedraogo',
            'email' => 'formateur@gmail.com',
            'phone' => '70111111',
            'password' => Hash::make('password01'),
            'role' => 'formateur',
            'bio' => 'Professeur de mathématiques avec 10 ans d\'expérience',
            'address' => 'Ouaga 2000',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Formateur::create([
            'user_id' => $formateur1->id,
            'specialites' => json_encode(['Mathématiques', 'Physique']),
            'diplomes' => json_encode(['Licence en Mathématiques', 'Master en Physique']),
            'experience_years' => 10,
            'disponibilites' => 'Lundi-Vendredi: 17h-20h, Samedi: 8h-12h',
            'type_cours' => json_encode(['individuel', 'groupe']),
            'note_moyenne' => 4.5,
            'nombre_avis' => 0,
        ]);

        $formateur2 = User::create([
            'name' => 'Marie Sawadogo',
            'email' => 'marie.formateur@gmail.com',
            'phone' => '70222222',
            'password' => Hash::make('password01'),
            'role' => 'formateur',
            'bio' => 'Enseignante de français et littérature',
            'address' => 'Somgandé',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Formateur::create([
            'user_id' => $formateur2->id,
            'specialites' => json_encode(['Français', 'Littérature', 'Philosophie']),
            'diplomes' => json_encode(['Master en Lettres Modernes']),
            'experience_years' => 8,
            'disponibilites' => 'Tous les jours: 16h-19h',
            'type_cours' => json_encode(['individuel', 'groupe', 'en_ligne']),
            'note_moyenne' => 4.8,
            'nombre_avis' => 0,
        ]);

        // 3. Créer des structures
        $structure1 = User::create([
            'name' => 'Centre Excellence Formation',
            'email' => 'contact@excellence.bf',
            'phone' => '70333333',
            'password' => Hash::make('password01'),
            'role' => 'structure',
            'bio' => 'Centre de formation professionnelle en informatique et gestion',
            'address' => 'Avenue Kwamé N\'Krumah',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Structure::create([
            'user_id' => $structure1->id,
            'nom_structure' => 'Centre Excellence Formation',
            'type_structure' => 'centre_formation',
            'numero_agrement' => 'AGR-2020-001',
            'domaines' => json_encode(['Informatique', 'Bureautique', 'Gestion']),
            'equipements' => json_encode(['Ordinateurs', 'Projecteurs', 'Salle climatisée', 'Wifi']),
            'nombre_formateurs' => 5,
            'note_moyenne' => 4.3,
            'nombre_avis' => 0,
        ]);

        $structure2 = User::create([
            'name' => 'Institut Langues Vivantes',
            'email' => 'contact@langues-vivantes.bf',
            'phone' => '70444444',
            'password' => Hash::make('password01'),
            'role' => 'structure',
            'bio' => 'Spécialiste de l\'enseignement des langues étrangères',
            'address' => 'Zone du Bois',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Structure::create([
            'user_id' => $structure2->id,
            'nom_structure' => 'Institut Langues Vivantes',
            'type_structure' => 'ecole_privee',
            'numero_agrement' => 'AGR-2019-045',
            'domaines' => json_encode(['Anglais', 'Français', 'Espagnol', 'Arabe']),
            'equipements' => json_encode(['Laboratoire de langues', 'Bibliothèque', 'Wifi']),
            'nombre_formateurs' => 3,
            'note_moyenne' => 4.6,
            'nombre_avis' => 0,
        ]);

        // 4. Créer des apprenants
        $apprenant1 = User::create([
            'name' => 'Fatou Traoré',
            'email' => 'apprenant@gmail.com',
            'phone' => '70555555',
            'password' => Hash::make('password01'),
            'role' => 'apprenant',
            'address' => 'Cissin',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Apprenant::create([
            'user_id' => $apprenant1->id,
            'niveau_etude' => 'lycee',
            'domaines_interet' => json_encode(['Mathématiques', 'Physique-Chimie']),
        ]);

        $apprenant2 = User::create([
            'name' => 'Ibrahim Kaboré',
            'email' => 'ibrahim.apprenant@gmail.com',
            'phone' => '70666666',
            'password' => Hash::make('password01'),
            'role' => 'apprenant',
            'address' => 'Gounghin',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Apprenant::create([
            'user_id' => $apprenant2->id,
            'niveau_etude' => 'superieur',
            'domaines_interet' => json_encode(['Informatique', 'Programmation', 'Web']),
        ]);

        $apprenant3 = User::create([
            'name' => 'Aminata Sanogo',
            'email' => 'aminata.apprenant@gmail.com',
            'phone' => '70777777',
            'password' => Hash::make('password01'),
            'role' => 'apprenant',
            'address' => 'Dapoya',
            'city' => 'Ouagadougou',
            'is_active' => true,
            'is_verified' => true,
        ]);

        Apprenant::create([
            'user_id' => $apprenant3->id,
            'niveau_etude' => 'college',
            'domaines_interet' => json_encode(['Français', 'Anglais']),
        ]);

        // 5. Créer des cours d'appuis
        $cours1 = CoursAppui::create([
            'formateur_id' => $formateur1->formateur->id,
            'titre' => 'Cours de Maths Terminale',
            'matiere' => 'Mathématiques',
            'niveau' => 'lycee',
            'classe_cible' => 'Terminale D',
            'description' => 'Cours de maths pour élèves de terminale - Préparation BAC',
            'type_cours' => json_encode(['individuel', 'groupe']),
            'tarif_indicatif' => '3 000',
            'zone_intervention' => 'Ouaga 2000 ou à domicile',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        $cours2 = CoursAppui::create([
            'formateur_id' => $formateur1->formateur->id,
            'titre' => 'Soutien Physique-Chimie',
            'matiere' => 'Physique-Chimie',
            'niveau' => 'lycee',
            'description' => 'Soutien en physique et chimie pour toutes les classes de lycée',
            'type_cours' => json_encode(['individuel']),
            'tarif_indicatif' => '2 500',
            'zone_intervention' => 'Ouaga 2000',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        $cours3 = CoursAppui::create([
            'formateur_id' => $formateur2->formateur->id,
            'titre' => 'Remise à niveau Français',
            'matiere' => 'Français',
            'niveau' => 'college',
            'description' => 'Remise à niveau en français - grammaire, orthographe, expression écrite',
            'type_cours' => json_encode(['individuel', 'groupe']),
            'tarif_indicatif' => '2 000',
            'zone_intervention' => 'Somgandé ou en ligne',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        // 6. Créer des formations
        $formation1 = Formation::create([
            'formateur_id' => $formateur2->formateur->id,
            'titre' => 'Préparation au BEPC',
            'domaine' => 'Éducation',
            'description' => 'Programme intensif de préparation au BEPC - toutes les matières',
            'programme' => 'Français, Mathématiques, SVT, Histoire-Géo, Anglais - 3 mois',
            'duree' => '3 mois',
            'niveau' => 'intermediaire',
            'type_formation' => 'presentiel',
            'prerequis' => 'Élève de 3ème',
            'certificat_delivre' => false,
            'tarif_indicatif' => '75 000',
            'periode' => 'Février à Avril 2025',
            'lieu' => 'Somgandé, Ouagadougou',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        $formation2 = Formation::create([
            'structure_id' => $structure1->structure->id,
            'titre' => 'Formation Bureautique Complète',
            'domaine' => 'Informatique',
            'description' => 'Maîtrisez Word, Excel, PowerPoint et Internet',
            'programme' => 'Module 1: Word - Module 2: Excel - Module 3: PowerPoint - Module 4: Internet et email',
            'duree' => '2 mois',
            'niveau' => 'debutant',
            'type_formation' => 'presentiel',
            'prerequis' => 'Aucun',
            'certificat_delivre' => true,
            'tarif_indicatif' => '50 000',
            'periode' => 'Janvier à Mars 2025',
            'lieu' => 'Avenue Kwamé N\'Krumah, Ouagadougou',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        $formation3 = Formation::create([
            'structure_id' => $structure1->structure->id,
            'titre' => 'Développement Web - HTML/CSS/JavaScript',
            'domaine' => 'Informatique',
            'description' => 'Apprenez à créer des sites web modernes et responsives',
            'programme' => 'HTML5, CSS3, JavaScript ES6, Projet final',
            'duree' => '4 mois',
            'niveau' => 'intermediaire',
            'type_formation' => 'hybride',
            'prerequis' => 'Bases en informatique',
            'certificat_delivre' => true,
            'tarif_indicatif' => '120 000',
            'periode' => 'Février à Mai 2025',
            'lieu' => 'Centre Excellence + en ligne',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        $formation4 = Formation::create([
            'structure_id' => $structure2->structure->id,
            'titre' => 'Anglais Niveau Débutant',
            'domaine' => 'Langues',
            'description' => 'Cours d\'anglais pour débutants - Expression orale et écrite',
            'programme' => 'Grammaire de base, Vocabulaire courant, Conversation, Compréhension',
            'duree' => '3 mois',
            'niveau' => 'debutant',
            'type_formation' => 'presentiel',
            'prerequis' => 'Aucun',
            'certificat_delivre' => true,
            'tarif_indicatif' => '60 000',
            'periode' => 'Janvier à Avril 2025',
            'lieu' => 'Zone du Bois, Ouagadougou',
            'status' => 'valide',
            'validated_by' => $admin->id,
            'validated_at' => now(),
            'nombre_inscriptions' => 0,
        ]);

        // 7. Créer des inscriptions terminées pour pouvoir ajouter des avis
        $inscription1 = Inscription::create([
            'apprenant_id' => $apprenant1->apprenant->id,
            'formateur_id' => $formateur1->formateur->id,
            'type_inscription' => 'cours_appui',
            'cours_appui_id' => $cours1->id,
            'message_apprenant' => 'Bonjour, je souhaite m\'inscrire pour des cours de maths. Je suis en terminale D.',
            'status' => 'terminee',
            'date_inscription' => now()->subMonths(2),
            'date_reponse' => now()->subMonths(2)->addDays(1),
            'reponse_formateur' => 'Inscription acceptée. Contactez-moi au 70111111',
            'date_terminee' => now()->subDays(5),
        ]);

        $inscription2 = Inscription::create([
            'apprenant_id' => $apprenant2->apprenant->id,
            'structure_id' => $structure1->structure->id,
            'type_inscription' => 'formation',
            'formation_id' => $formation2->id,
            'message_apprenant' => 'Je veux apprendre la bureautique pour mon travail.',
            'status' => 'terminee',
            'date_inscription' => now()->subMonths(3),
            'date_reponse' => now()->subMonths(3)->addDays(1),
            'reponse_formateur' => 'Bienvenue! Contactez-nous au 70333333',
            'date_terminee' => now()->subDays(10),
        ]);

        $inscription3 = Inscription::create([
            'apprenant_id' => $apprenant3->apprenant->id,
            'formateur_id' => $formateur2->formateur->id,
            'type_inscription' => 'cours_appui',
            'cours_appui_id' => $cours3->id,
            'message_apprenant' => 'J\'ai besoin d\'aide en français, je suis en 4ème.',
            'status' => 'terminee',
            'date_inscription' => now()->subMonths(1),
            'date_reponse' => now()->subMonths(1)->addDays(1),
            'reponse_formateur' => 'Pas de problème! Appellez-moi au 70222222',
            'date_terminee' => now()->subDays(3),
        ]);

        // 8. Créer des avis
        Avis::create([
            'apprenant_id' => $apprenant1->apprenant->id,
            'avisable_type' => CoursAppui::class,
            'avisable_id' => $cours1->id,
            'note' => 5,
            'commentaire' => 'Excellent professeur! Très pédagogue et patient. Grâce à lui j\'ai eu 15/20 au BAC en maths.',
        ]);

        Avis::create([
            'apprenant_id' => $apprenant2->apprenant->id,
            'avisable_type' => Formation::class,
            'avisable_id' => $formation2->id,
            'note' => 4,
            'commentaire' => 'Très bonne formation. Matériel moderne et formateurs compétents. Seul bémol: la salle était parfois bruyante.',
        ]);

        Avis::create([
            'apprenant_id' => $apprenant3->apprenant->id,
            'avisable_type' => CoursAppui::class,
            'avisable_id' => $cours3->id,
            'note' => 5,
            'commentaire' => 'Madame Marie est formidable! Elle explique très bien et mes notes se sont améliorées.',
        ]);

        // Mettre à jour les notes moyennes et nombres d'avis
        $formateur1->formateur->update([
            'note_moyenne' => 5.0,
            'nombre_avis' => 1,
        ]);

        $formateur2->formateur->update([
            'note_moyenne' => 5.0,
            'nombre_avis' => 1,
        ]);

        $structure1->structure->update([
            'note_moyenne' => 4.0,
            'nombre_avis' => 1,
        ]);

        $this->command->info('✅ Données de démonstration créées avec succès!');
        $this->command->info('');
        $this->command->info('📧 Comptes créés:');
        $this->command->info('   Admin: admin@gmail.com');
        $this->command->info('   Formateur 1: jean.formateur@gmail.com');
        $this->command->info('   Formateur 2: marie.formateur@gmail.com');
        $this->command->info('   Structure 1: contact@excellence.bf');
        $this->command->info('   Structure 2: contact@langues-vivantes.bf');
        $this->command->info('   Apprenant 1: fatou.apprenant@gmail.com');
        $this->command->info('   Apprenant 2: ibrahim.apprenant@gmail.com');
        $this->command->info('   Apprenant 3: aminata.apprenant@gmail.com');
        $this->command->info('');
        $this->command->info('🔑 Tous les mots de passe: password01');
    }
}
