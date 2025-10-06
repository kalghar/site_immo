<?php

namespace App\Repository;

use App\Entity\Photo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Photo
 * Fournit des méthodes pour interroger et gérer les photos des propriétés
 */
class PhotoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Photo::class);
    }

    /**
     * Trouve toutes les photos d'une annonce, triées par ordre d'affichage
     * Utile pour afficher la galerie dans le bon ordre
     */
    public function findByListingOrdered(int $listingId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.listing = :listingId')
            ->setParameter('listingId', $listingId)
            ->orderBy('p.displayOrder', 'ASC')
            ->addOrderBy('p.id', 'ASC') // Ordre secondaire par ID pour la stabilité
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve la dernière photo d'une annonce (celle avec l'ordre d'affichage le plus élevé)
     * Utile pour déterminer l'ordre du prochain ajout de photo
     */
    public function findLastPhotoByListing(int $listingId): ?Photo
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.listing = :listingId')
            ->setParameter('listingId', $listingId)
            ->orderBy('p.displayOrder', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve toutes les photos d'une annonce sans tri spécifique
     * Utile pour les opérations de gestion (suppression, modification)
     */
    public function findByListing(int $listingId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.listing = :listingId')
            ->setParameter('listingId', $listingId)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve la photo principale d'une annonce
     * Utile pour afficher l'image principale dans les listes
     */
    public function findMainPhotoByListing(int $listingId): ?Photo
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.listing = :listingId')
            ->andWhere('p.isMain = :isMain')
            ->setParameter('listingId', $listingId)
            ->setParameter('isMain', true)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Compte le nombre de photos d'une annonce
     * Utile pour les statistiques et la validation
     */
    public function countByListing(int $listingId): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.listing = :listingId')
            ->setParameter('listingId', $listingId)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les photos d'une annonce avec pagination
     * Utile pour les galeries avec beaucoup de photos
     */
    public function findByListingWithPagination(int $listingId, int $page = 1, int $limit = 12): array
    {
        $offset = ($page - 1) * $limit;
        
        $photos = $this->createQueryBuilder('p')
            ->andWhere('p.listing = :listingId')
            ->setParameter('listingId', $listingId)
            ->orderBy('p.displayOrder', 'ASC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $total = $this->countByListing($listingId);

        return [
            'photos' => $photos,
            'total' => $total,
            'pages' => ceil($total / $limit),
            'currentPage' => $page
        ];
    }

    /**
     * Sauvegarde une photo en base de données
     * Méthode utilitaire pour la persistance
     */
    public function save(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->persist($photo);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime une photo de la base de données
     * Méthode utilitaire pour la suppression
     */
    public function remove(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->remove($photo);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
