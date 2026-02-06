<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ressource;
use App\Models\CategorieRessource;
use Illuminate\Support\Str;

class RessourceSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Serveurs physiques' => [
                'Serveur de calcul',
                'Serveur de base de données',
                'Serveur applicatif',
                'Serveur de virtualisation',
                'Serveur de sauvegarde',
                'Serveur GPU / calcul intensif'
            ],
            'Machines virtuelles' => [
                'VM Linux',
                'VM Windows',
                'VM de test / développement',
                'VM de production',
                'VM haute disponibilité',
                'VM à ressources dédiées'
            ],
            'Stockage' => [
                'Baie de stockage SAN',
                'Stockage NAS',
                'Stockage objet',
                'Disque virtuel',
                'Volume de sauvegarde',
                'Stockage SSD / HDD'
            ],
            'Équipements réseau' => [
                'Routeur',
                'Switch',
                'Pare-feu',
                'Load Balancer',
                'Point d’accès réseau',
                'Équipement VPN'
            ],
            'Réseau virtuel' => [
                'VLAN',
                'Sous-réseau virtuel',
                'Tunnel VPN',
                'Réseau privé virtuel (VPC)'
            ],
            'Sécurité' => [
                'Pare-feu virtuel',
                'IDS / IPS',
                'Certificat SSL',
                'Passerelle de sécurité'
            ]
        ];

        foreach ($data as $categorieNom => $ressources) {
            $categorie = CategorieRessource::where('nom', $categorieNom)->first();

            if (!$categorie) {
                continue;
            }

            foreach ($ressources as $ressourceNom) {
                Ressource::create([
                    'nom' => $ressourceNom,
                    'img' => Str::lower($ressourceNom) . '.png',
                    'description' => $ressourceNom,
                    'cpu' => '4 vCPU',
                    'ram' => '8 Go',
                    'capacite_stockage' => '500 Go',
                    'bande_passante' => '1 Gbps',
                    'os' => 'Linux',
                    'localisation' => 'Datacenter 1',
                    'statut' => 'disponible',
                    'id_categorie' => $categorie->id_categorie
                ]);
            }
        }
    }
}
