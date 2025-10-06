<?php

namespace App\Repository;

use App\Entity\Listing;
use App\Entity\User;
use App\Enum\PropertyStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Listing
 * 
 * Ce repository contient les méthodes pour interroger la base de données
 * et récupérer les annonces selon différents critères
 */
class ListingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Listing::class);
    }

    /**
     * Récupère toutes les annonces publiées triées par date de création
     * 
     * @return Listing[] Retourne un tableau d'annonces publiées
     */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->setParameter('status', PropertyStatus::PUBLIE)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les dernières annonces publiées (limitées)
     * 
     * @param int $limit Nombre maximum d'annonces à récupérer
     * @return Listing[] Retourne un tableau d'annonces récentes
     */
    public function findLatest(int $limit = 6): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->setParameter('status', PropertyStatus::PUBLIE)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les annonces d'un utilisateur spécifique
     * 
     * @param int $userId L'identifiant de l'utilisateur
     * @return Listing[] Retourne un tableau d'annonces de l'utilisateur
     */
    public function findByOwner(int $userId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.owner = :userId')
            ->setParameter('userId', $userId)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les annonces d'une catégorie spécifique
     * 
     * @param int $categoryId L'identifiant de la catégorie
     * @return Listing[] Retourne un tableau d'annonces de la catégorie
     */
    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.category = :categoryId')
            ->andWhere('p.status = :status')
            ->setParameter('categoryId', $categoryId)
            ->setParameter('status', PropertyStatus::PUBLIE)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche des annonces selon plusieurs critères
     * 
     * @param array $criteria Critères de recherche
     * @return Listing[] Retourne un tableau d'annonces correspondantes
     */
    public function searchWithFilters(array $criteria): array
    {
        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.status = :status')
            ->setParameter('status', PropertyStatus::PUBLIE);

        // Filtre par type de bien
        if (isset($criteria['propertyType']) && !empty($criteria['propertyType'])) {
            $qb->andWhere('p.propertyType = :propertyType')
               ->setParameter('propertyType', $criteria['propertyType']);
        }

        // Filtre par type de transaction
        if (isset($criteria['transactionType']) && !empty($criteria['transactionType'])) {
            $qb->andWhere('p.transactionType = :transactionType')
               ->setParameter('transactionType', $criteria['transactionType']);
        }

        // Filtre par catégorie
        if (isset($criteria['category']) && !empty($criteria['category'])) {
            $qb->andWhere('p.category = :category')
               ->setParameter('category', $criteria['category']);
        }

        // Filtre par recherche textuelle (titre, description, ville)
        if (isset($criteria['search']) && !empty($criteria['search'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('p.title', ':search'),
                    $qb->expr()->like('p.description', ':search'),
                    $qb->expr()->like('p.city', ':search')
                )
            )
            ->setParameter('search', '%' . $criteria['search'] . '%');
        }

        // Filtre par prix minimum
        if (isset($criteria['minPrice']) && !empty($criteria['minPrice'])) {
            $qb->andWhere('p.price >= :minPrice')
               ->setParameter('minPrice', $criteria['minPrice']);
        }

        // Filtre par prix maximum
        if (isset($criteria['maxPrice']) && !empty($criteria['maxPrice'])) {
            $qb->andWhere('p.price <= :maxPrice')
               ->setParameter('maxPrice', $criteria['maxPrice']);
        }

        // Filtre par surface minimum
        if (isset($criteria['minSurface']) && !empty($criteria['minSurface'])) {
            $qb->andWhere('p.surface >= :minSurface')
               ->setParameter('minSurface', $criteria['minSurface']);
        }

        // Filtre par surface maximum
        if (isset($criteria['maxSurface']) && !empty($criteria['maxSurface'])) {
            $qb->andWhere('p.surface <= :maxSurface')
               ->setParameter('maxSurface', $criteria['maxSurface']);
        }

        return $qb->orderBy('p.createdAt', 'DESC')
                 ->getQuery()
                 ->getResult();
    }

    /**
     * Recherche avancée des annonces avec pagination
     * 
     * Cette méthode étend searchWithFilters() en ajoutant :
     * - Tri personnalisé
     * - Pagination
     * - Comptage total des résultats
     * 
     * @param array $criteria Critères de recherche et pagination
     * @return array Retourne un tableau avec 'listings' et 'total'
     */
    public function searchWithFiltersAndPagination(array $criteria): array
    {
        // ===== CONSTRUCTION DE LA REQUÊTE PRINCIPALE =====
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')  // Jointure avec la catégorie
            ->andWhere('p.status = :status')
            ->setParameter('status', PropertyStatus::PUBLIE);

        // ===== APPLICATION DES FILTRES =====
        
        // Filtre par type de bien
        if (isset($criteria['propertyType']) && !empty($criteria['propertyType'])) {
            $qb->andWhere('p.propertyType = :propertyType')
               ->setParameter('propertyType', $criteria['propertyType']);
        }

        // Filtre par type de transaction
        if (isset($criteria['transactionType']) && !empty($criteria['transactionType'])) {
            $qb->andWhere('p.transactionType = :transactionType')
               ->setParameter('transactionType', $criteria['transactionType']);
        }

        // Filtre par catégorie
        if (isset($criteria['category']) && !empty($criteria['category'])) {
            $qb->andWhere('c.id = :category')
               ->setParameter('category', $criteria['category']);
        }

        // Filtre par recherche textuelle (titre, description, ville)
        if (isset($criteria['search']) && !empty($criteria['search'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('p.title', ':search'),
                    $qb->expr()->like('p.description', ':search'),
                    $qb->expr()->like('p.city', ':search')
                )
            )
            ->setParameter('search', '%' . $criteria['search'] . '%');
        }

        // Filtre par prix minimum
        if (isset($criteria['minPrice']) && !empty($criteria['minPrice'])) {
            $qb->andWhere('p.price >= :minPrice')
               ->setParameter('minPrice', $criteria['minPrice']);
        }

        // Filtre par prix maximum
        if (isset($criteria['maxPrice']) && !empty($criteria['maxPrice'])) {
            $qb->andWhere('p.price <= :maxPrice')
               ->setParameter('maxPrice', $criteria['maxPrice']);
        }

        // Filtre par surface minimum
        if (isset($criteria['minSurface']) && !empty($criteria['minSurface'])) {
            $qb->andWhere('p.surface >= :minSurface')
               ->setParameter('minSurface', $criteria['minSurface']);
        }

        // Filtre par surface maximum
        if (isset($criteria['maxSurface']) && !empty($criteria['maxSurface'])) {
            $qb->andWhere('p.surface <= :maxSurface')
               ->setParameter('maxSurface', $criteria['maxSurface']);
        }

        // ===== COMPTAGE TOTAL DES RÉSULTATS =====
        $countQb = clone $qb;
        $total = $countQb->select('COUNT(p.id)')
                         ->getQuery()
                         ->getSingleScalarResult();

        // ===== TRI DES RÉSULTATS =====
        $sortBy = $criteria['sortBy'] ?? 'createdAt';
        $sortOrder = $criteria['sortOrder'] ?? 'DESC';
        
        // Validation des champs de tri autorisés
        $allowedSortFields = ['createdAt', 'price', 'surface', 'title', 'city'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'createdAt';
        }
        
        $qb->orderBy('p.' . $sortBy, $sortOrder);

        // ===== PAGINATION =====
        $limit = $criteria['limit'] ?? 12;
        $offset = (($criteria['page'] ?? 1) - 1) * $limit;
        
        $qb->setMaxResults($limit)
           ->setFirstResult($offset);

        // ===== EXÉCUTION DE LA REQUÊTE =====
        $properties = $qb->getQuery()->getResult();

        return [
            'listings' => $properties,
            'total' => $total
        ];
    }

    /**
     * Récupère les statistiques des annonces
     * 
     * @return array Retourne un tableau de statistiques
     */
    public function getStatistics(): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(p.id) as total, p.status')
            ->groupBy('p.status');

        $results = $qb->getQuery()->getResult();

        $stats = [
            'total' => 0,
            'published' => 0,
            'draft' => 0
        ];

        foreach ($results as $result) {
            $stats['total'] += $result['total'];
            if ($result['status'] === PropertyStatus::PUBLIE) {
                $stats['published'] = $result['total'];
            } elseif ($result['status'] === PropertyStatus::BROUILLON) {
                $stats['draft'] = $result['total'];
            }
        }

        return $stats;
    }

    /**
     * Compte le nombre total d'annonces publiées
     * 
     * Cette méthode est utilisée sur la page d'accueil pour afficher
     * le nombre total d'annonces disponibles
     * 
     * @return int Nombre d'annonces publiées
     */
    public function countPublished(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.status = :status')
            ->setParameter('status', PropertyStatus::PUBLIE)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Sauvegarde une annonce
     * 
     * @param Listing $listing L'annonce à sauvegarder
     * @param bool $flush Si true, exécute le flush immédiatement
     */
    public function save(Listing $listing, bool $flush = false): void
    {
        $this->getEntityManager()->persist($listing);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime une annonce
     * 
     * @param Listing $listing L'annonce à supprimer
     * @param bool $flush Si true, exécute le flush immédiatement
     */
    public function remove(Listing $listing, bool $flush = false): void
    {
        $this->getEntityManager()->remove($listing);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Récupère toutes les annonces d'un utilisateur spécifique
     * 
     * @param User $user L'utilisateur propriétaire des annonces
     * @return Listing[] Retourne un tableau d'annonces de l'utilisateur
     */
    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.owner = :user')
            ->setParameter('user', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre d'annonces d'un utilisateur
     * 
     * @param User $user L'utilisateur propriétaire des annonces
     * @return int Nombre d'annonces de l'utilisateur
     */
    public function countByUser(User $user): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.owner = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Compte le nombre d'annonces d'un utilisateur par statut
     * 
     * @param User $user L'utilisateur propriétaire des annonces
     * @param string $status Le statut des annonces
     * @return int Nombre d'annonces de l'utilisateur avec ce statut
     */
    public function countByUserAndStatus(User $user, string $status): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.owner = :user')
            ->andWhere('p.status = :status')
            ->setParameter('user', $user)
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère les annonces récentes d'un utilisateur
     * 
     * @param User $user L'utilisateur propriétaire des annonces
     * @param int $limit Nombre maximum d'annonces à récupérer
     * @return Listing[] Retourne un tableau d'annonces récentes de l'utilisateur
     */
    public function findRecentByUser(User $user, int $limit = 5): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.owner = :user')
            ->setParameter('user', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
