<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Contrôleur pour la page "À propos"
 * 
 * Cette page respecte l'énoncé du TP :
 * - Mission du site
 * - Rappel des règles de publication
 */
class AboutController extends AbstractController
{
    /**
     * Page "À propos" - Présentation du site et règles de publication
     * 
     * Route : /about
     * Méthode : GET
     * Accès : Public (tout le monde peut voir cette page)
     * 
     * Selon l'énoncé du TP : "À propos : mission du site, rappel des règles de publication"
     */
    #[Route('/about', name: 'app_about')]
    public function index(): Response
    {
        // ===== DONNÉES DE LA PAGE =====
        $aboutData = [
            // Informations sur le site
            'site' => [
                'name' => 'Site de Petites Annonces Immobilières',
                'mission' => 'Permettre à des propriétaires de publier des annonces (vente ou location) et à des visiteurs de parcourir, filtrer et consulter ces annonces.',
                'version' => 'Version 1.0 - Première version du site',
                'objective' => 'Simple, claire et fonctionnelle'
            ],
            
            // Règles de publication
            'rules' => [
                'title' => 'Règles de Publication',
                'items' => [
                    'Toutes les annonces doivent respecter la législation en vigueur',
                    'Les informations fournies doivent être exactes et à jour',
                    'Les photos doivent représenter fidèlement le bien',
                    'Le prix affiché doit être le prix réel demandé',
                    'Les coordonnées du propriétaire doivent être valides'
                ]
            ],
            
            // Fonctionnalités du site
            'features' => [
                'title' => 'Fonctionnalités Principales',
                'items' => [
                    'Publication d\'annonces immobilières (vente et location)',
                    'Recherche et filtrage avancés',
                    'Galerie de photos pour chaque bien',
                    'Gestion des catégories de biens',
                    'Espace propriétaire sécurisé',
                    'Système d\'authentification utilisateur'
                ]
            ],
            
            // Types de biens acceptés
            'propertyTypes' => [
                'title' => 'Types de Biens Acceptés',
                'items' => [
                    'Maisons individuelles et mitoyennes',
                    'Appartements et studios',
                    'Terrains constructibles',
                    'Locaux commerciaux',
                    'Bâtiments industriels'
                ]
            ],
            
            // Contact et support
            'contact' => [
                'title' => 'Contact et Support',
                'message' => 'Pour toute question concernant les règles de publication ou le fonctionnement du site, n\'hésitez pas à nous contacter.',
                'email' => 'support@immobilier-example.com'
            ]
        ];

        // ===== RENDU DU TEMPLATE =====
        return $this->render('about/index.html.twig', [
            'about' => $aboutData
        ]);
    }
}
