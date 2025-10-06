<?php

/**
 * Contrôleur de connexion des utilisateurs
 * 
 * Ce contrôleur gère la connexion des utilisateurs existants.
 * Il utilise le composant Security de Symfony pour l'authentification.
 * 
 * @package App\Controller
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Controller;

// Import des classes nécessaires
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  // Classe de base pour les contrôleurs
use Symfony\Component\HttpFoundation\Response;                    // Classe pour gérer les réponses HTTP
use Symfony\Component\Routing\Annotation\Route;                   // Attribut pour définir les routes
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;  // Utilitaires d'authentification

/**
 * Class LoginController
 * 
 * Contrôleur qui gère la connexion des utilisateurs.
 * Il utilise le composant Security de Symfony pour l'authentification.
 */
class LoginController extends AbstractController
{
    /**
     * Page de connexion - Affichage du formulaire
     * 
     * Cette méthode affiche le formulaire de connexion.
     * Elle est accessible via la route /login et utilise la méthode GET.
     * 
     * Route : /login
     * Nom de la route : app_login
     * Méthode HTTP : GET
     * 
     * @param AuthenticationUtils $authenticationUtils Utilitaires d'authentification
     * @return Response La réponse HTTP contenant le formulaire de connexion
     */
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // ===== RÉCUPÉRATION DES ERREURS D'AUTHENTIFICATION =====
        // Récupération de la dernière erreur d'authentification (si elle existe)
        $error = $authenticationUtils->getLastAuthenticationError();
        
        // ===== RÉCUPÉRATION DU DERNIER NOM D'UTILISATEUR =====
        // Récupération du dernier nom d'utilisateur saisi (pour pré-remplir le champ)
        $lastUsername = $authenticationUtils->getLastUsername();

        // ===== RENDU DU TEMPLATE =====
        // Affichage du template de connexion avec les données d'authentification
        return $this->render('security/login.html.twig', [
            'error' => $error,                 // Dernière erreur d'authentification
            'pageTitle' => 'Connexion',        // Titre de la page
            'pageDescription' => 'Connectez-vous à votre compte'  // Description de la page
        ]);
    }

    /**
     * Déconnexion de l'utilisateur
     * 
     * Cette méthode gère la déconnexion de l'utilisateur.
     * Elle est accessible via la route /logout.
     * 
     * Route : /logout
     * Nom de la route : app_logout
     * Méthode HTTP : GET
     * 
     * Note : Cette méthode ne sera jamais appelée car Symfony intercepte
     * la route /logout avant qu'elle n'atteigne le contrôleur.
     * 
     * @return void
     */
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Cette méthode ne sera jamais appelée
        // Symfony intercepte la route /logout et gère la déconnexion automatiquement
        throw new \LogicException('Cette méthode peut être vide - elle sera interceptée par la configuration de sécurité');
    }
}

/**
 * NOTES IMPORTANTES SUR CE CONTRÔLEUR :
 * 
 * 1. AUTHENTIFICATION :
 *    - Utilise le composant Security de Symfony
 *    - Gère automatiquement les erreurs de connexion
 *    - Récupère le dernier nom d'utilisateur saisi
 * 
 * 2. SÉCURITÉ :
 *    - Protection automatique contre les attaques CSRF
 *    - Gestion sécurisée des sessions
 *    - Déconnexion automatique
 * 
 * 3. UX/UI :
 *    - Pré-remplissage du champ email
 *    - Affichage des erreurs de connexion
 *    - Messages informatifs
 * 
 * 4. ARCHITECTURE :
 *    - Séparation des responsabilités
 *    - Injection de dépendances
 *    - Code réutilisable et maintenable
 */
