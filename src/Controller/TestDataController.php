<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Listing;
use App\Entity\User;
use App\Enum\PropertyStatus;
use App\Enum\PropertyType;
use App\Enum\TransactionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de test pour créer des données de démonstration
 * 
 * ATTENTION : Ce contrôleur est uniquement pour les tests et le développement
 * Il ne doit PAS être utilisé en production !
 * 
 * Il permet de créer rapidement des données de test pour :
 * - Tester la page d'accueil
 * - Vérifier l'affichage des annonces
 * - Démonstrer les fonctionnalités
 */
#[Route('/test')]
class TestDataController extends AbstractController
{
    /**
     * Crée des propriétés de démonstration pour tester la page d'accueil
     * 
     * Route : /test/create-demo-properties
     * 
     * Cette méthode crée 6 propriétés de test avec des données variées
     * pour permettre de tester l'affichage de la page d'accueil
     * 
     * @param EntityManagerInterface $entityManager Gestionnaire d'entités Doctrine
     * @return Response Message de confirmation
     */
    #[Route('/create-demo-properties', name: 'app_test_create_demo_properties')]
    public function createDemoProperties(EntityManagerInterface $entityManager): Response
    {
        // Vérifie si des annonces existent déjà
        $existingListings = $entityManager->getRepository(Listing::class)->findAll();
        if (count($existingListings) >= 6) {
            return new Response(
                '<h1>Données de test déjà créées</h1>' .
                '<p>Il y a déjà ' . count($existingListings) . ' annonces dans la base de données.</p>' .
                '<p><a href="/home">Retour à l\'accueil</a></p>',
                Response::HTTP_OK,
                ['Content-Type' => 'text/html; charset=utf-8']
            );
        }

        // Récupère ou crée une catégorie de test
        $category = $entityManager->getRepository(Category::class)->findOneBy(['name' => 'Maison']);
        if (!$category) {
            $category = new Category();
            $category->setName('Maison');
            $category->setSlug('maison');
            $entityManager->persist($category);
        }

        // Récupère ou crée un utilisateur de test
        $user = $entityManager->getRepository(User::class)->findOneBy(['email' => 'demo@example.com']);
        if (!$user) {
            $user = new User();
            $user->setFirstName('Démo');
            $user->setLastName('Utilisateur');
            $user->setEmail('demo@example.com');
            $user->setPassword('$2y$13$demo'); // Mot de passe hashé de démonstration
            $user->setRoles(['ROLE_USER']);
            $entityManager->persist($user);
        }

        // Données de démonstration pour les propriétés
        $demoData = [
            [
                'title' => 'Belle maison 4 pièces avec jardin',
                'description' => 'Magnifique maison familiale avec un grand jardin, garage et cave. Idéale pour une famille.',
                'transactionType' => TransactionType::VENTE,
                'propertyType' => PropertyType::MAISON,
                'address' => '123 Rue de la Paix',
                'zipcode' => '75001',
                'city' => 'Paris',
                'surface' => 120,
                'rooms' => 6,
                'bedrooms' => 3,
                'price' => 450000,
                'equipments' => 'Jardin, Garage, Cave, Terrasse'
            ],
            [
                'title' => 'Appartement moderne 2 pièces',
                'description' => 'Appartement rénové avec goût, proche des transports et commerces.',
                'transactionType' => TransactionType::LOCATION,
                'propertyType' => PropertyType::APPARTEMENT,
                'address' => '456 Avenue des Champs',
                'zipcode' => '69001',
                'city' => 'Lyon',
                'surface' => 45,
                'rooms' => 2,
                'bedrooms' => 1,
                'price' => 850,
                'equipments' => 'Balcon, Ascenseur, Interphone'
            ],
            [
                'title' => 'Terrain constructible 500m²',
                'description' => 'Terrain viabilisé, constructible immédiatement. Vue dégagée.',
                'transactionType' => TransactionType::VENTE,
                'propertyType' => PropertyType::TERRAIN,
                'address' => '789 Chemin des Oliviers',
                'zipcode' => '13001',
                'city' => 'Marseille',
                'surface' => 500,
                'rooms' => 0,
                'bedrooms' => 0,
                'price' => 150000,
                'equipments' => 'Viabilisé, Clôturé'
            ],
            [
                'title' => 'Local commercial 80m²',
                'description' => 'Local commercial bien situé, vitrine, arrière-boutique et stockage.',
                'transactionType' => TransactionType::LOCATION,
                'propertyType' => PropertyType::LOCAL_COMMERCIAL,
                'address' => '321 Boulevard du Commerce',
                'zipcode' => '31000',
                'city' => 'Toulouse',
                'surface' => 80,
                'rooms' => 3,
                'bedrooms' => 0,
                'price' => 1200,
                'equipments' => 'Vitrine, Arrière-boutique, Stockage'
            ],
            [
                'title' => 'Bureau 60m² avec parking',
                'description' => 'Bureau moderne avec espace de réunion et parking privé.',
                'transactionType' => TransactionType::VENTE,
                'propertyType' => PropertyType::BUREAU,
                'address' => '654 Rue de l\'Entreprise',
                'zipcode' => '44000',
                'city' => 'Nantes',
                'surface' => 60,
                'rooms' => 2,
                'bedrooms' => 0,
                'price' => 180000,
                'equipments' => 'Parking, Climatisation, Sécurité'
            ],
            [
                'title' => 'Maison de ville 3 pièces',
                'description' => 'Charmante maison de ville avec cour intérieure et cave.',
                'transactionType' => TransactionType::VENTE,
                'propertyType' => PropertyType::MAISON,
                'address' => '987 Place du Marché',
                'zipcode' => '21000',
                'city' => 'Dijon',
                'surface' => 85,
                'rooms' => 4,
                'bedrooms' => 2,
                'price' => 280000,
                'equipments' => 'Cour intérieure, Cave, Cheminée'
            ]
        ];

        // Crée les annonces de démonstration
        $createdCount = 0;
        foreach ($demoData as $data) {
            $listing = new Listing();
            $listing->setTitle($data['title']);
            $listing->setDescription($data['description']);
            $listing->setTransactionType($data['transactionType']);
            $listing->setPropertyType($data['propertyType']);
            $listing->setAddress($data['address']);
            $listing->setZipcode($data['zipcode']);
            $listing->setCity($data['city']);
            $listing->setSurface($data['surface']);
            $listing->setRooms($data['rooms']);
            $listing->setBedrooms($data['bedrooms']);
            $listing->setPrice($data['price']);
            $listing->setEquipments($data['equipments']);
            $listing->setStatus(PropertyStatus::PUBLIE);
            $listing->setCategory($category);
            $listing->setOwner($user);
            $listing->setAvailability(new \DateTime('+1 month'));

            $entityManager->persist($listing);
            $createdCount++;
        }

        // Sauvegarde en base de données
        $entityManager->flush();

        return new Response(
            '<h1>Données de test créées avec succès !</h1>' .
            '<p>' . $createdCount . ' annonces de démonstration ont été créées.</p>' .
            '<p><a href="/home">Voir la page d\'accueil</a></p>' .
            '<p><a href="/listing/">Voir toutes les annonces</a></p>',
            Response::HTTP_OK,
            ['Content-Type' => 'text/html; charset=utf-8']
        );
    }
}
