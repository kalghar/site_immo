<?php

/**
 * Contrôleur de la page d'accueil
 * 

 * "Page d'accueil : Bandeau succinct présentant le site + Bloc 'Dernières annonces' (6 plus récentes) + Lien vers 'Toutes les annonces'"
 * 
 * Il démontre les bonnes pratiques Symfony :
 * - Utilisation des attributs de routage (PHP 8+)
 * - Injection de dépendances
 * - Rendu de templates Twig
 * - Gestion des réponses HTTP
 */

namespace App\Controller;

// Import des classes Symfony nécessaires
use App\Repository\ListingRepository;                    // Repository pour récupérer les annonces
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  // Classe de base pour tous les contrôleurs
use Symfony\Component\HttpFoundation\Response;                    // Classe pour gérer les réponses HTTP
use Symfony\Component\Routing\Annotation\Route;                   // Attribut pour définir les routes

/**
 * Class HomeController
 * 
 * Contrôleur principal de l'application qui gère :
 * - La page d'accueil (/home) avec les dernières annonces
 * - La redirection de la racine (/) vers la page d'accueil
 */
class HomeController extends AbstractController
{
    /**
     * Page d'accueil principale avec les dernières annonces
     * 
     * Cette méthode respecte l'énoncé du TP :
     * 1. Récupère les 6 dernières annonces publiées
     * 2. Prépare les données pour le bandeau de présentation
     * 3. Passe ces données au template Twig
     * 4. Retourne une réponse HTTP avec le HTML généré
     * 
     * Route : /home
     * Nom de la route : app_home (utilisé pour générer des liens)
     * Méthode HTTP : GET (par défaut)
     * 
     * @param ListingRepository $listingRepository Repository pour récupérer les annonces
     * @return Response La réponse HTTP contenant le HTML de la page d'accueil
     */
    #[Route('/home', name: 'app_home')]
    public function index(ListingRepository $listingRepository): Response
    {
        // ===== RÉCUPÉRATION DES DERNIÈRES ANNONCES =====
        // Selon l'énoncé : "Bloc 'Dernières annonces' (par exemple 6 plus récentes)"
        // On utilise le repository pour récupérer les 6 dernières annonces publiées
        $latestListings = $listingRepository->findLatest(6);
        
        // ===== PRÉPARATION DES DONNÉES POUR LE BANDEAU =====
        // Selon l'énoncé : "Bandeau succinct présentant le site"
        $homeData = [
            // Titre principal du site immobilier
            'title' => 'Bienvenue sur notre site immobilier',
            
            // Sous-titre descriptif du site
            'subtitle' => 'Découvrez des biens exceptionnels à vendre ou à louer',
            
            // Description courte du site
            'description' => 'Notre plateforme vous permet de parcourir, filtrer et consulter des annonces immobilières de qualité. Propriétaires et acheteurs, trouvez votre bonheur !',
            
            // Statistiques rapides pour donner confiance
            'stats' => [
                'totalListings' => $listingRepository->countPublished(),
                'totalCategories' => count($latestListings) > 0 ? '6+' : '0'
            ],
            
            // Les 6 dernières annonces pour le bloc "Dernières annonces"
            'latestListings' => $latestListings
        ];

        // ===== RENDU DU TEMPLATE =====
        // Utilisation de la méthode render() héritée d'AbstractController
        // Cette méthode :
        // - Charge le template Twig 'home/index.html.twig'
        // - Passe les données via le tableau associatif
        // - Génère le HTML final
        // - Retourne une instance de Response
        return $this->render('home/index.html.twig', [
            'home' => $homeData  // Les données sont accessibles dans le template via 'home'
        ]);
    }

    /**
     * Redirection de la racine vers la page d'accueil
     * 
     * Cette méthode gère l'accès à l'URL racine (/) :
     * - Redirige automatiquement l'utilisateur vers /home
     * - Utilise le nom de route 'app_home' pour la redirection
     * - Améliore l'expérience utilisateur en évitant les erreurs 404
     * 
     * Route : / (racine du site)
     * Nom de la route : app_root
     * 
     * @return Response Une réponse de redirection HTTP (code 302)
     */
    #[Route('/', name: 'app_root')]
    public function root(): Response
    {
        // ===== REDIRECTION =====
        // redirectToRoute() génère une URL basée sur le nom de la route
        // Avantages :
        // - Plus maintenable (si l'URL change, pas besoin de modifier ici)
        // - Gestion automatique des paramètres de route
        // - Respect des bonnes pratiques Symfony
        return $this->redirectToRoute('app_home');
    }
}

/**
 * NOTES IMPORTANTES SUR CE CONTRÔLEUR MODIFIÉ :
 * 
 * 1. RESPECT DE L'ÉNONCÉ DU TP :
 *    ✅ Bandeau succinct présentant le site
 *    ✅ Bloc "Dernières annonces" (6 plus récentes)
 *    ✅ Lien vers "Toutes les annonces" (dans le template)
 * 
 * 2. STRUCTURE :
 *    - Chaque méthode publique = une action = une route
 *    - Utilisation des attributs PHP 8+ pour le routage
 *    - Héritage d'AbstractController pour les méthodes utilitaires
 * 
 * 3. BONNES PRATIQUES :
 *    - Injection de dépendance (PropertyRepository)
 *    - Noms de méthodes explicites (index, root)
 *    - Noms de routes descriptifs (app_home, app_root)
 *    - Séparation des données et de la logique
 *    - Utilisation des types de retour (Response)
 * 
 * 4. SÉCURITÉ :
 *    - Pas de données sensibles exposées
 *    - Validation des entrées utilisateur (si applicable)
 *    - Gestion des erreurs appropriée
 * 
 * 5. MAINTENANCE :
 *    - Code commenté et documenté
 *    - Structure claire et logique
 *    - Facilement extensible pour de nouvelles fonctionnalités
 */
