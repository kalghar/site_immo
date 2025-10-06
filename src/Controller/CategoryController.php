<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Contrôleur pour la gestion des catégories
 * 
 * Ce contrôleur gère l'affichage et la création des catégories
 * de biens immobiliers (Maison, Appartement, Terrain, etc.)
 */
#[Route('/category')]
class CategoryController extends AbstractController
{
    /**
     * Affiche la liste de toutes les catégories
     * 
     * Route : /category/
     * Méthode : GET
     */
    #[Route('/', name: 'app_category_index', methods: ['GET'])]
    public function index(CategoryRepository $categoryRepository): Response
    {
        // Récupère toutes les catégories triées par nom
        $categories = $categoryRepository->findAllOrderedByName();

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    /**
     * Crée des catégories de base pour le développement
     * 
     * Route : /category/create-defaults
     * Méthode : GET
     * 
     * ATTENTION : Cette route ne doit être utilisée qu'en développement !
     * IMPORTANT : Cette route doit être AVANT la route {slug} pour éviter les conflits
     */
    #[Route('/create-defaults', name: 'app_category_create_defaults', methods: ['GET'])]
    public function createDefaults(EntityManagerInterface $entityManager): Response
    {
        // Vérifie que nous sommes en environnement de développement
        if (!$this->getParameter('kernel.debug')) {
            throw $this->createAccessDeniedException('Cette route n\'est disponible qu\'en développement');
        }

        // Crée les catégories de base
        $defaultCategories = [
            'Maison' => 'maison',
            'Appartement' => 'appartement',
            'Terrain' => 'terrain',
            'Local commercial' => 'local-commercial',
            'Bureau' => 'bureau',
            'Garage' => 'garage',
            'Parking' => 'parking',
            'Château' => 'chateau',
            'Manoir' => 'manoir',
            'Ferme' => 'ferme'
        ];

        $createdCount = 0;
        $existingCount = 0;

        foreach ($defaultCategories as $name => $slug) {
            // Vérifie si la catégorie existe déjà
            $existingCategory = $entityManager->getRepository(Category::class)->findOneBy(['slug' => $slug]);
            
            if (!$existingCategory) {
                // Crée une nouvelle catégorie
                $category = new Category();
                $category->setName($name);
                $category->setSlug($slug);
                
                $entityManager->persist($category);
                $createdCount++;
            } else {
                $existingCount++;
            }
        }

        // Sauvegarde toutes les nouvelles catégories
        $entityManager->flush();

        // Affiche un message de confirmation
        $this->addFlash('success', sprintf(
            'Catégories créées : %d, Catégories existantes : %d',
            $createdCount,
            $existingCount
        ));

        // Redirige vers la liste des catégories
        return $this->redirectToRoute('app_category_index');
    }

    /**
     * Affiche une catégorie spécifique par son slug
     * 
     * Route : /category/{slug}
     * Méthode : GET
     * 
     * ATTENTION : Cette route doit être APRÈS create-defaults pour éviter les conflits
     * 
     * @param string $slug Le slug de la catégorie
     */
    #[Route('/{slug}', name: 'app_category_show', methods: ['GET'])]
    public function show(string $slug, CategoryRepository $categoryRepository): Response
    {
        // Récupère la catégorie par son slug
        $category = $categoryRepository->findBySlug($slug);

        // Si la catégorie n'existe pas, lance une exception 404
        if (!$category) {
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        return $this->render('category/show.html.twig', [
            'category' => $category,
        ]);
    }
}
