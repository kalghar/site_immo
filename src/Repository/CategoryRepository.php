<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Category
 * 
 * Ce repository contient les méthodes pour interroger la base de données
 * et récupérer les catégories selon différents critères
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    /**
     * Récupère toutes les catégories triées par nom
     * 
     * @return Category[] Retourne un tableau de catégories
     */
    public function findAllOrderedByName(): array
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère une catégorie par son slug
     * 
     * @param string $slug Le slug de la catégorie
     * @return Category|null La catégorie trouvée ou null
     */
    public function findBySlug(string $slug): ?Category
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.slug = :slug')
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Récupère les catégories qui ont des propriétés
     * 
     * @return Category[] Retourne un tableau de catégories avec des propriétés
     */
    public function findWithProperties(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.properties', 'p')
            ->andWhere('p.id IS NOT NULL')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère le nombre de propriétés par catégorie
     * 
     * @return array Retourne un tableau avec le nom de la catégorie et le nombre de propriétés
     */
    public function countPropertiesByCategory(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.name', 'COUNT(p.id) as propertyCount')
            ->leftJoin('c.properties', 'p')
            ->groupBy('c.id', 'c.name')
            ->orderBy('propertyCount', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche des catégories par nom (recherche partielle)
     * 
     * @param string $searchTerm Le terme de recherche
     * @return Category[] Retourne un tableau de catégories correspondantes
     */
    public function searchByName(string $searchTerm): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.name LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Sauvegarde une catégorie et gère automatiquement le slug
     * 
     * @param Category $category La catégorie à sauvegarder
     * @param bool $flush Si true, exécute le flush immédiatement
     */
    public function save(Category $category, bool $flush = false): void
    {
        // Génère automatiquement le slug si il n'existe pas
        if (empty($category->getSlug())) {
            $slug = $this->generateSlug($category->getName());
            $category->setSlug($slug);
        }

        $this->getEntityManager()->persist($category);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime une catégorie
     * 
     * @param Category $category La catégorie à supprimer
     * @param bool $flush Si true, exécute le flush immédiatement
     */
    public function remove(Category $category, bool $flush = false): void
    {
        $this->getEntityManager()->remove($category);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Génère un slug unique à partir d'un nom
     * 
     * @param string $name Le nom de la catégorie
     * @return string Le slug généré
     */
    private function generateSlug(string $name): string
    {
        // Convertit en minuscules et remplace les espaces par des tirets
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');

        // Vérifie si le slug existe déjà et ajoute un numéro si nécessaire
        $originalSlug = $slug;
        $counter = 1;
        
        while ($this->findBySlug($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
