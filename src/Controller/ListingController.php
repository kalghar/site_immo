<?php

namespace App\Controller;

use App\Entity\Listing;
use App\Entity\Category;
use App\Repository\ListingRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour la gestion des biens immobiliers
 * 
 * Ce contrôleur gère toutes les opérations sur les annonces :
 * - Affichage des biens
 * - Création de nouvelles annonces
 * - Modification des annonces existantes
 * - Suppression des annonces
 * - Gestion des photos
 */
#[Route('/listing')]
class ListingController extends AbstractController
{
    /**
     * Affiche la liste de tous les biens immobiliers publiés avec recherche et filtres
     * 
     * Route : /property/
     * Méthode : GET
     * Accès : Public (tout le monde peut voir les annonces)
     * 
     * Fonctionnalités ajoutées selon l'énoncé du TP :
     * - Recherche par texte (titre, description, ville)
     * - Filtres par catégorie, type de bien, type de transaction
     * - Filtres par prix et surface
     * - Tri des résultats
     * - Pagination
     */
    #[Route('/', name: 'app_listing_index', methods: ['GET'])]
    public function index(Request $request, ListingRepository $listingRepository, CategoryRepository $categoryRepository): Response
    {
        // ===== RÉCUPÉRATION DES PARAMÈTRES DE RECHERCHE =====
        $search = $request->query->get('search', '');           // Recherche par texte
        $category = $request->query->get('category', '');       // Filtre par catégorie
        $propertyType = $request->query->get('propertyType', ''); // Filtre par type de bien
        $transactionType = $request->query->get('transactionType', ''); // Filtre par type de transaction
        $minPrice = $request->query->get('minPrice', '');       // Prix minimum
        $maxPrice = $request->query->get('maxPrice', '');       // Prix maximum
        $minSurface = $request->query->get('minSurface', '');   // Surface minimum
        $maxSurface = $request->query->get('maxSurface', '');   // Surface maximum
        $sortBy = $request->query->get('sortBy', 'createdAt'); // Tri par
        $sortOrder = $request->query->get('sortOrder', 'DESC'); // Ordre de tri
        $page = max(1, (int) $request->query->get('page', 1)); // Page courante

        // ===== CONSTRUCTION DES CRITÈRES DE RECHERCHE =====
        $criteria = [
            'search' => $search,
            'category' => $category,
            'propertyType' => $propertyType,
            'transactionType' => $transactionType,
            'minPrice' => $minPrice ? (float) $minPrice : null,
            'maxPrice' => $maxPrice ? (float) $maxPrice : null,
            'minSurface' => $minSurface ? (int) $minSurface : null,
            'maxSurface' => $maxSurface ? (int) $maxSurface : null,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'page' => $page,
            'limit' => 12 // 12 propriétés par page
        ];

        // ===== RÉCUPÉRATION DES RÉSULTATS FILTRÉS =====
        $searchResults = $listingRepository->searchWithFiltersAndPagination($criteria);
        
        // ===== RÉCUPÉRATION DES DONNÉES POUR LES FILTRES =====
        $categories = $categoryRepository->findAllOrderedByName();
        $propertyTypes = \App\Enum\PropertyType::cases();
        $transactionTypes = \App\Enum\TransactionType::cases();

        // ===== CALCUL DES STATISTIQUES =====
        $totalProperties = $searchResults['total'];
        $totalPages = ceil($totalProperties / $criteria['limit']);

        return $this->render('listing/index.html.twig', [
            'listings' => $searchResults['listings'],
            'categories' => $categories,
            'propertyTypes' => $propertyTypes,
            'transactionTypes' => $transactionTypes,
            'searchCriteria' => $criteria,
            'pagination' => [
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'totalItems' => $totalProperties,
                'itemsPerPage' => $criteria['limit']
            ]
        ]);
    }

    /**
     * Affiche le formulaire de création d'un nouveau bien immobilier
     * 
     * Route : /property/new
     * Méthode : GET
     * Accès : Utilisateurs connectés uniquement
     */
    #[Route('/new', name: 'app_listing_new', methods: ['GET'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function new(CategoryRepository $categoryRepository): Response
    {
        // Récupère toutes les catégories pour le formulaire
        $categories = $categoryRepository->findAllOrderedByName();

        return $this->render('listing/new.html.twig', [
            'categories' => $categories,
        ]);
    }

    /**
     * Traite la soumission du formulaire de création
     * 
     * Route : /property/new
     * Méthode : POST
     * Accès : Utilisateurs connectés uniquement
     */
    #[Route('/new', name: 'app_listing_create', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupère les données du formulaire
        $data = $request->request->all();

        // Validation basique des données
        if (empty($data['title']) || empty($data['description']) || empty($data['category_id'])) {
            $this->addFlash('error', 'Tous les champs obligatoires doivent être remplis');
            return $this->redirectToRoute('app_listing_new');
        }

        // Récupère la catégorie sélectionnée
        $category = $entityManager->getRepository(Category::class)->find($data['category_id']);
        if (!$category) {
            $this->addFlash('error', 'Catégorie invalide');
            return $this->redirectToRoute('app_listing_new');
        }

        // Crée un nouveau bien immobilier
        $property = new Listing();
        $property->setTitle($data['title']);
        $property->setDescription($data['description']);
        
        // Utilise les nouvelles propriétés enum
        $property->setPropertyType(\App\Enum\PropertyType::from($data['propertyType'] ?? 'maison'));
        $property->setTransactionType(\App\Enum\TransactionType::from($data['transactionType'] ?? 'vente'));
        $property->setStatus(\App\Enum\ListingStatus::from($data['status'] ?? 'brouillon'));
        
        $property->setAddress($data['address'] ?? null);
        $property->setZipcode($data['zipcode'] ?? '00000');
        $property->setCity($data['city'] ?? 'Ville non spécifiée');
        $property->setSurface((int) ($data['surface'] ?? 0));
        $property->setRooms((int) ($data['rooms'] ?? 1));
        $property->setBedrooms((int) ($data['bedrooms'] ?? 0));
        $property->setPrice((float) ($data['price'] ?? 0));
        $property->setCategory($category);
        $property->setOwner($this->getUser());

        // Sauvegarde le bien immobilier
        $entityManager->persist($property);
        $entityManager->flush();

        // Message de succès
        $this->addFlash('success', 'Votre bien immobilier a été créé avec succès !');

        // Redirige vers la page de détail du bien créé
        return $this->redirectToRoute('app_listing_show', ['id' => $property->getId()]);
    }

    /**
     * Affiche le formulaire de modification d'un bien immobilier
     * 
     * Route : /property/{id}/edit
     * Méthode : GET
     * Accès : Propriétaire du bien ou administrateur uniquement
     * 
     * @param string $id L'identifiant du bien immobilier (sera converti en int)
     */
    #[Route('/{id}/edit', name: 'app_listing_edit', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function edit(string $id, ListingRepository $listingRepository, CategoryRepository $categoryRepository): Response
    {
        // Convertit l'ID en entier
        $propertyId = (int) $id;
        
        // Récupère le bien immobilier
        $property = $listingRepository->find($propertyId);
        if (!$property) {
            throw $this->createNotFoundException('Bien immobilier non trouvé');
        }

        // Vérifie que l'utilisateur peut modifier ce bien
        if (!$this->isGranted('ROLE_ADMIN') && $property->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier ce bien immobilier');
        }

        // Récupère toutes les catégories pour le formulaire
        $categories = $categoryRepository->findAllOrderedByName();

        return $this->render('listing/edit.html.twig', [
            'property' => $property,
            'categories' => $categories,
        ]);
    }

    /**
     * Traite la soumission du formulaire de modification
     * 
     * Route : /property/{id}/edit
     * Méthode : POST
     * Accès : Propriétaire du bien ou administrateur uniquement
     * 
     * @param string $id L'identifiant du bien immobilier (sera converti en int)
     */
    #[Route('/{id}/edit', name: 'app_listing_update', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function update(string $id, Request $request, ListingRepository $listingRepository, EntityManagerInterface $entityManager): Response
    {
        // Convertit l'ID en entier
        $propertyId = (int) $id;
        
        // Récupère le bien immobilier
        $property = $listingRepository->find($propertyId);
        if (!$property) {
            throw $this->createNotFoundException('Bien immobilier non trouvé');
        }

        // Vérifie que l'utilisateur peut modifier ce bien
        if (!$this->isGranted('ROLE_ADMIN') && $property->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier ce bien immobilier');
        }

        // Récupère les données du formulaire
        $data = $request->request->all();

        // Met à jour les propriétés du bien
        $property->setTitle($data['title'] ?? $property->getTitle());
        $property->setDescription($data['description'] ?? $property->getDescription());
        
        // Utilise les nouvelles propriétés enum
        if (isset($data['propertyType'])) {
            $property->setPropertyType(\App\Enum\PropertyType::from($data['propertyType']));
        }
        if (isset($data['transactionType'])) {
            $property->setTransactionType(\App\Enum\TransactionType::from($data['transactionType']));
        }
        if (isset($data['status'])) {
            $property->setStatus(\App\Enum\ListingStatus::from($data['status']));
        }
        
        $property->setAddress($data['address'] ?? $property->getAddress());
        $property->setZipcode($data['zipcode'] ?? $property->getZipcode());
        $property->setCity($data['city'] ?? $property->getCity());
        $property->setSurface((int) ($data['surface'] ?? $property->getSurface()));
        $property->setRooms((int) ($data['rooms'] ?? $property->getRooms()));
        $property->setBedrooms((int) ($data['bedrooms'] ?? $property->getBedrooms()));
        $property->setPrice((float) ($data['price'] ?? $property->getPrice()));

        // Sauvegarde les modifications
        $entityManager->flush();

        // Message de succès
        $this->addFlash('success', 'Votre bien immobilier a été modifié avec succès !');

        // Redirige vers la page de détail du bien
        return $this->redirectToRoute('app_listing_show', ['id' => $property->getId()]);
    }

    /**
     * Supprime un bien immobilier
     * 
     * Route : /property/{id}/delete
     * Méthode : POST
     * Accès : Propriétaire du bien ou administrateur uniquement
     * 
     * @param string $id L'identifiant du bien immobilier (sera converti en int)
     */
    #[Route('/{id}/delete', name: 'app_listing_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(string $id, ListingRepository $listingRepository, EntityManagerInterface $entityManager): Response
    {
        // Convertit l'ID en entier
        $propertyId = (int) $id;
        
        // Récupère le bien immobilier
        $property = $listingRepository->find($propertyId);
        if (!$property) {
            throw $this->createNotFoundException('Bien immobilier non trouvé');
        }

        // Vérifie que l'utilisateur peut supprimer ce bien
        if (!$this->isGranted('ROLE_ADMIN') && $property->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer ce bien immobilier');
        }

        // Supprime le bien immobilier
        $entityManager->remove($property);
        $entityManager->flush();

        // Message de succès
        $this->addFlash('success', 'Votre bien immobilier a été supprimé avec succès !');

        // Redirige vers la liste des biens
        return $this->redirectToRoute('app_listing_index');
    }

    /**
     * Affiche les biens immobiliers d'une catégorie spécifique
     * 
     * Route : /property/category/{slug}
     * Méthode : GET
     * Accès : Public
     * 
     * @param string $slug Le slug de la catégorie
     */
    #[Route('/category/{slug}', name: 'app_listing_by_category', methods: ['GET'])]
    public function byCategory(string $slug, CategoryRepository $categoryRepository, ListingRepository $listingRepository): Response
    {
        // Récupère la catégorie par son slug
        $category = $categoryRepository->findBySlug($slug);
        if (!$category) {
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        // Récupère tous les biens publiés de cette catégorie
        $properties = $listingRepository->findByCategory($category->getId());

        return $this->render('listing/by_category.html.twig', [
            'category' => $category,
            'properties' => $properties,
        ]);
    }

    /**
     * Affiche les détails d'un bien immobilier
     * 
     * Route : /property/{id}
     * Méthode : GET
     * Accès : Public (tout le monde peut voir les détails)
     * 
     * @param string $id L'identifiant du bien immobilier (sera converti en int)
     */
    #[Route('/{id}', name: 'app_listing_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(string $id, ListingRepository $listingRepository): Response
    {
        // Convertit l'ID en entier
        $propertyId = (int) $id;
        
        // Récupère le bien immobilier par son ID
        $property = $listingRepository->find($propertyId);

        // Si le bien n'existe pas, lance une exception 404
        if (!$property) {
            throw $this->createNotFoundException('Bien immobilier non trouvé');
        }

        // Si le bien n'est pas publié et que l'utilisateur n'est pas le propriétaire
        if (!$property->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            if (!$this->getUser() || $property->getOwner() !== $this->getUser()) {
                throw $this->createAccessDeniedException('Ce bien immobilier n\'est pas accessible');
            }
        }

        return $this->render('listing/show.html.twig', [
            'listing' => $property,
        ]);
    }
}
