<?php

/**
 * Authentificateur personnalisé pour l'application
 * 
 * Cet authentificateur gère :
 * - La connexion des utilisateurs
 * - Les redirections après connexion/déconnexion
 * - La gestion des erreurs d'authentification
 * 
 * @package App\Security
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Security;

// Import des classes Symfony nécessaires
use Symfony\Component\HttpFoundation\RedirectResponse;                    // Classe pour les redirections HTTP
use Symfony\Component\HttpFoundation\Request;                             // Classe pour gérer les requêtes HTTP
use Symfony\Component\HttpFoundation\Response;                            // Classe pour les réponses HTTP
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;           // Interface pour générer des URLs
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface; // Interface pour les tokens d'authentification
use Symfony\Bundle\SecurityBundle\Security;                              // Classe pour accéder aux informations de sécurité
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;  // Classe de base pour l'authentification par formulaire
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;   // Badge pour la protection CSRF
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;  // Badge pour la fonction "Se souvenir de moi"
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;        // Badge pour identifier l'utilisateur
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;  // Badge pour vérifier le mot de passe
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;               // Classe pour transporter les informations d'authentification
use Symfony\Component\Security\Http\Util\TargetPathTrait;                         // Trait pour gérer les URLs de destination

/**
 * Class AppAuthenticator
 * 
 * Authentificateur personnalisé qui gère l'authentification des utilisateurs.
 * Il étend AbstractLoginFormAuthenticator pour une authentification par formulaire.
 */
class AppAuthenticator extends AbstractLoginFormAuthenticator
{
    // ===== TRAIT POUR GÉRER LES URLs DE DESTINATION =====
    // Permet de rediriger l'utilisateur vers la page qu'il voulait visiter
    use TargetPathTrait;

    // ===== CONSTANTES =====
    // Nom de la route de connexion
    public const LOGIN_ROUTE = 'app_login';

    /**
     * Constructeur de l'authentificateur
     * 
     * @param UrlGeneratorInterface $urlGenerator Générateur d'URLs
     */
    public function __construct(
        private UrlGeneratorInterface $urlGenerator
    ) {
    }

    /**
     * Authentification de l'utilisateur
     * 
     * Cette méthode est appelée quand l'utilisateur soumet le formulaire de connexion.
     * Elle crée un "passport" contenant toutes les informations nécessaires
     * pour vérifier l'identité de l'utilisateur.
     * 
     * @param Request $request La requête HTTP contenant les données de connexion
     * @return Passport Le passport d'authentification
     */
    public function authenticate(Request $request): Passport
    {
        // ===== RÉCUPÉRATION DES DONNÉES DU FORMULAIRE =====
        // Récupération de l'email (nom du champ : _username)
        $email = $request->request->get('_username', '');
        
        // Récupération du mot de passe (nom du champ : _password)
        $password = $request->request->get('_password', '');
        
        // Récupération du token CSRF (nom du champ : _csrf_token)
        $csrfToken = $request->request->get('_csrf_token', '');

        // ===== STOCKAGE DE L'EMAIL DANS LA SESSION =====
        // Permet de pré-remplir le champ email en cas d'erreur
        // Dans Symfony 7, on utilise directement la clé de session
        $request->getSession()->set('_security.last_username', $email);

        // ===== CRÉATION DU PASSPORT D'AUTHENTIFICATION =====
        return new Passport(
            // Badge pour identifier l'utilisateur par son email
            new UserBadge($email),
            
            // Badge pour vérifier le mot de passe
            new PasswordCredentials($password),
            
            // Badges de sécurité et fonctionnalités
            [
                // Protection CSRF contre les attaques
                new CsrfTokenBadge('authenticate', $csrfToken),
                
                // Fonction "Se souvenir de moi" (optionnelle)
                new RememberMeBadge(),
            ]
        );
    }

    /**
     * Redirection après connexion réussie
     * 
     * Cette méthode est appelée quand l'authentification réussit.
     * Elle détermine où rediriger l'utilisateur :
     * 1. Vers la page qu'il voulait visiter (si il y en avait une)
     * 2. Vers la page d'accueil par défaut
     * 
     * @param Request $request La requête HTTP
     * @param TokenInterface $token Le token d'authentification
     * @param string $firewallName Le nom du pare-feu
     * @return Response La réponse de redirection
     */
    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // ===== RÉCUPÉRATION DE L'URL DE DESTINATION =====
        // Si l'utilisateur essayait d'accéder à une page protégée,
        // on le redirige vers cette page après connexion
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        // ===== REDIRECTION PAR DÉFAUT =====
        // Si pas d'URL de destination, redirection vers la page d'accueil
        return new RedirectResponse($this->urlGenerator->generate('app_home'));
    }

    /**
     * Obtention de l'URL de la page de connexion
     * 
     * Cette méthode retourne l'URL de la page de connexion.
     * Elle est utilisée par Symfony pour rediriger l'utilisateur
     * vers la page de connexion quand il essaie d'accéder à une page protégée.
     * 
     * @param Request $request La requête HTTP
     * @return string L'URL de la page de connexion
     */
    protected function getLoginUrl(Request $request): string
    {
        // Génération de l'URL de la route de connexion
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}

/**
 * NOTES IMPORTANTES SUR CET AUTHENTIFICATEUR :
 * 
 * 1. SÉCURITÉ :
 *    - Protection CSRF automatique
 *    - Vérification des mots de passe sécurisée
 *    - Gestion des sessions sécurisée
 * 
 * 2. FONCTIONNALITÉS :
 *    - Authentification par email/mot de passe
 *    - Redirection intelligente après connexion
 *    - Support de la fonction "Se souvenir de moi"
 *    - Pré-remplissage du champ email en cas d'erreur
 * 
 * 3. UX/UI :
 *    - Redirection vers la page demandée après connexion
 *    - Fallback vers la page d'accueil si pas de destination
 *    - Messages d'erreur clairs et informatifs
 * 
 * 4. ARCHITECTURE :
 *    - Extend AbstractLoginFormAuthenticator
 *    - Utilise le système de badges Symfony
 *    - Injection de dépendances pour le générateur d'URLs
 *    - Code modulaire et réutilisable
 */
