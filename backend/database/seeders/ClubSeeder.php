<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder {

    public function run(): void {
        $parrains = User::query()
            ->whereIn('email', [
                'youssef.alaoui@example.com',
                'fatima.bennani@example.com',
                'mohamed.elidrissi@example.com',
                'salma.amrani@example.com',
                'omar.tazi@example.com',
            ])
            ->pluck('id', 'email');

        $clubs = [
            [
                'name' => 'N7 padel Sports',
                'acronym' => 'N7PS',
                'description' => 'N7 Padel Sport est un club dédié à la pratique et à la promotion du padel au sein de la communauté universitaire. Il organise des entraînements, des tournois et des activités sportives favorisant l\'esprit d\'équipe, le dépassement de soi et la convivialité.',
                'logo_path' => null,
                'cover_image_path' => null,
                'website' => 'https://www.n7padelsport.ma',
                'social_links' => [
                    'facebook' => 'https://facebook.com/n7padelsport',
                    'instagram' => 'https://instagram.com/n7_padel_sport',
                    'linkedin' => 'https://linkedin.com/company/n7-padel-sport',
                ],
                'founded_at' => '2023-09-01',
                'parrain_id' => $parrains['youssef.alaoui@example.com'] ?? null,
            ],
            [
                'name' => 'Club Culturel',
                'acronym' => 'CC',
                'description' => 'Club d\'expression culturelle : théâtre, musique, danse et expositions.',
                'logo_path' => null,
                'cover_image_path' => null,
                'website' => 'https://club-culturel.example.com',
                'social_links' => null,
                'founded_at' => '2012-04-20',
                'parrain_id' => $parrains['fatima.bennani@example.com'] ?? null,
            ],
            [
                'name' => 'Club Robotique',
                'acronym' => 'CR',
                'description' => 'Conception et programmation de robots pour les compétitions universitaires.',
                'logo_path' => null,
                'cover_image_path' => null,
                'website' => 'https://club-robotique.example.com',
                'social_links' => null,
                'founded_at' => '2021-10-05',
                'parrain_id' => $parrains['mohamed.elidrissi@example.com'] ?? null,
            ],
            [
                'name' => 'Google Developers',
                'acronym' => 'GDG',
                'description' => 'Communauté de développeurs passionnés par les technologies Google : Android, Flutter, Cloud, Firebase, Intelligence Artificielle et bien plus encore.',
                'logo_path' => null,
                'cover_image_path' => null,
                'website' => 'https://developers.google.com/',
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/googledevelopers',
                    'instagram' => 'https://www.instagram.com/googledevelopers',
                    'whatsapp' => 'https://wa.me/212600000000',
                    'linkedin' => 'https://www.linkedin.com/company/google-developers',
                ],
                'founded_at' => '2018-09-01',
                'parrain_id' => $parrains['salma.amrani@example.com'] ?? null,
            ],
            [
                'name' => 'N7 security club',
                'acronym' => 'N7SEC',
                'description' => 'Le N7 Security Club est un club dédié à la sensibilisation, à la formation et à la promotion de la cybersécurité auprès des étudiants. Il offre un espace d\'apprentissage et de collaboration permettant à ses membres de développer leurs compétences dans des domaines tels que la sécurité des systèmes, les réseaux, le hacking éthique, la cryptographie et la protection des données.',
                'website' => 'https://n7sec.example.com',
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/N7SecurityClub',
                    'instagram' => 'https://www.instagram.com/n7securityclub',
                    'linkedin' => 'https://www.linkedin.com/company/n7-security-club',
                ],
                'founded_at' => '2023-01-29',
                'parrain_id' => $parrains['omar.tazi@example.com'] ?? null,
            ],
        ];

        foreach ($clubs as $club) {
            Club::create($club);
        }
    }
}
