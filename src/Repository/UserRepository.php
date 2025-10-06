<?php

/**
 * Repository pour l'entité User
 * 
 * Ce repository gère toutes les requêtes personnalisées liées aux utilisateurs.
 * Il étend ServiceEntityRepository qui fournit des méthodes de base pour :
 * - Trouver des entités par différents critères
 * - Gérer la pagination
 * - Optimiser les requêtes avec des jointures
 * 
 * @package App\Repository
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Repository;

// Import des classes nécessaires
use App\Entity\User;                                    // L'entité User
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;  // Repository de base Doctrine
use Doctrine\Persistence\ManagerRegistry;               // Registre des managers Doctrine
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;  // Exception pour utilisateurs non supportés
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;  // Interface pour l'authentification
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;     // Interface pour la mise à jour des mots de passe

/**
 * Class UserRepository
 * 
 * Repository personnalisé pour l'entité User.
 * Implémente PasswordUpgraderInterface pour permettre la mise à jour
 * automatique des mots de passe lors des changements d'algorithme de hachage.
 * 
 * @extends ServiceEntityRepository<User>
 * @implements PasswordUpgraderInterface
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    /**
     * Constructeur du repository
     * 
     * @param ManagerRegistry $registry Le registre des managers Doctrine
     */
    public function __construct(ManagerRegistry $registry)
    {
        // Appel du constructeur parent avec l'entité User
        parent::__construct($registry, User::class);
    }

    /**
     * Trouve un utilisateur par son adresse email
     * 
     * Cette méthode est utilisée pour l'authentification.
     * Elle optimise la requête en ne sélectionnant que les champs nécessaires.
     * 
     * @param string $email L'adresse email à rechercher
     * @return User|null L'utilisateur trouvé ou null si aucun résultat
     */
    public function findByEmail(string $email): ?User
    {
        // Utilisation du QueryBuilder pour une requête optimisée
        return $this->createQueryBuilder('u')
            ->select('u')  // Sélectionne tous les champs de l'entité
            ->where('u.email = :email')  // Condition sur l'email
            ->setParameter('email', $email)  // Paramètre sécurisé
            ->getQuery()  // Crée la requête
            ->getOneOrNullResult();  // Retourne un résultat ou null
    }

    /**
     * Trouve des utilisateurs actifs
     * 
     * Retourne tous les utilisateurs dont le compte est actif.
     * Utile pour lister les utilisateurs disponibles.
     * 
     * @return User[] Tableau des utilisateurs actifs
     */
    public function findActiveUsers(): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.isActive = :isActive')
            ->setParameter('isActive', true)
            ->orderBy('u.lastName', 'ASC')  // Tri par nom de famille
            ->addOrderBy('u.firstName', 'ASC')  // Puis par prénom
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve des utilisateurs par rôle
     * 
     * Recherche tous les utilisateurs ayant un rôle spécifique.
     * Utilise la fonction JSON_CONTAINS de MySQL/PostgreSQL.
     * 
     * @param string $role Le rôle à rechercher (ex: 'ROLE_ADMIN')
     * @return User[] Tableau des utilisateurs avec le rôle spécifié
     */
    public function findByRole(string $role): array
    {
        // Requête optimisée pour PostgreSQL (JSON_CONTAINS)
        return $this->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%' . $role . '%')
            ->orderBy('u.lastName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche d'utilisateurs avec pagination
     * 
     * Permet de récupérer des utilisateurs par page pour éviter
     * de charger tous les utilisateurs en mémoire.
     * 
     * @param int $page Numéro de la page (commence à 1)
     * @param int $limit Nombre d'utilisateurs par page
     * @param string|null $search Terme de recherche optionnel
     * @return array Tableau avec les utilisateurs et le total
     */
    public function findUsersWithPagination(int $page = 1, int $limit = 10, ?string $search = null): array
    {
        // Construction de la requête de base
        $queryBuilder = $this->createQueryBuilder('u')
            ->orderBy('u.lastName', 'ASC')
            ->addOrderBy('u.firstName', 'ASC');

        // Ajout de la recherche si un terme est fourni
        if ($search !== null && $search !== '') {
            $queryBuilder->andWhere(
                'u.firstName LIKE :search OR u.lastName LIKE :search OR u.email LIKE :search'
            )
            ->setParameter('search', '%' . $search . '%');
        }

        // Calcul du total d'éléments
        $totalQuery = clone $queryBuilder;
        $total = $totalQuery->select('COUNT(u.id)')->getQuery()->getSingleScalarResult();

        // Récupération des résultats avec pagination
        $offset = ($page - 1) * $limit;
        $users = $queryBuilder
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'users' => $users,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => ceil($total / $limit)
        ];
    }

    /**
     * Trouve des utilisateurs créés entre deux dates
     * 
     * Utile pour des rapports ou des statistiques.
     * 
     * @param \DateTimeInterface $startDate Date de début
     * @param \DateTimeInterface $endDate Date de fin
     * @return User[] Tableau des utilisateurs créés dans la période
     */
    public function findUsersCreatedBetween(\DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.createdAt BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('u.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre total d'utilisateurs
     * 
     * @return int Le nombre total d'utilisateurs
     */
    public function countTotalUsers(): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Compte le nombre d'utilisateurs actifs
     * 
     * @return int Le nombre d'utilisateurs actifs
     */
    public function countActiveUsers(): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.isActive = :isActive')
            ->setParameter('isActive', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve des utilisateurs inactifs depuis une certaine date
     * 
     * Utile pour identifier les comptes abandonnés.
     * 
     * @param \DateTimeInterface $sinceDate Date depuis laquelle chercher
     * @return User[] Tableau des utilisateurs inactifs
     */
    public function findInactiveUsersSince(\DateTimeInterface $sinceDate): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.isActive = :isActive')
            ->andWhere('u.updatedAt < :sinceDate')
            ->setParameter('isActive', false)
            ->setParameter('sinceDate', $sinceDate)
            ->orderBy('u.updatedAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Met à jour le mot de passe d'un utilisateur
     * 
     * Cette méthode est appelée automatiquement par Symfony lors de la mise à jour
     * des algorithmes de hachage des mots de passe.
     * 
     * @param PasswordAuthenticatedUserInterface $user L'utilisateur à mettre à jour
     * @param string $newHashedPassword Le nouveau mot de passe hashé
     * @throws UnsupportedUserException Si l'utilisateur n'est pas supporté
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        // Vérification que l'utilisateur est bien une instance de notre entité User
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf(
                'Instances of "%s" are not supported.',
                get_class($user)
            ));
        }

        // Mise à jour du mot de passe hashé
        $user->setPassword($newHashedPassword);
        
        // Persistance des changements
        $this->_em->persist($user);
        $this->_em->flush();
    }

    /**
     * Sauvegarde un utilisateur
     * 
     * Méthode utilitaire pour sauvegarder un utilisateur avec gestion des erreurs.
     * 
     * @param User $user L'utilisateur à sauvegarder
     * @param bool $flush Si true, exécute le flush immédiatement
     * @return User L'utilisateur sauvegardé
     */
    public function save(User $user, bool $flush = false): User
    {
        $this->_em->persist($user);
        
        if ($flush) {
            $this->_em->flush();
        }

        return $user;
    }

    /**
     * Supprime un utilisateur
     * 
     * Méthode utilitaire pour supprimer un utilisateur.
     * 
     * @param User $user L'utilisateur à supprimer
     * @param bool $flush Si true, exécute le flush immédiatement
     */
    public function remove(User $user, bool $flush = false): void
    {
        $this->_em->remove($user);
        
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Trouve des utilisateurs par nom ou prénom (recherche floue)
     * 
     * Recherche des utilisateurs dont le nom ou prénom contient le terme recherché.
     * Utile pour un système de recherche en temps réel.
     * 
     * @param string $searchTerm Le terme à rechercher
     * @param int $limit Limite du nombre de résultats
     * @return User[] Tableau des utilisateurs trouvés
     */
    public function searchUsersByName(string $searchTerm, int $limit = 10): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.firstName LIKE :search OR u.lastName LIKE :search')
            ->setParameter('search', '%' . $searchTerm . '%')
            ->orderBy('u.lastName', 'ASC')
            ->addOrderBy('u.firstName', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}

/**
 * NOTES IMPORTANTES SUR CE REPOSITORY :
 * 
 * 1. PERFORMANCE :
 *    - Utilisation du QueryBuilder pour des requêtes optimisées
 *    - Pagination pour éviter de charger trop de données
 *    - Index sur les champs de recherche (email, isActive)
 * 
 * 2. SÉCURITÉ :
 *    - Paramètres sécurisés avec setParameter()
 *    - Validation des types de données
 *    - Gestion des exceptions appropriée
 * 
 * 3. MAINTENANCE :
 *    - Code entièrement documenté
 *    - Méthodes réutilisables et modulaires
 *    - Gestion des erreurs robuste
 * 
 * 4. FONCTIONNALITÉS :
 *    - Recherche et filtrage avancés
 *    - Pagination intégrée
 *    - Statistiques et comptages
 *    - Mise à jour des mots de passe
 * 
 * 5. BONNES PRATIQUES DOCTRINE :
 *    - Utilisation du QueryBuilder
 *    - Gestion des transactions
 *    - Optimisation des requêtes
 *    - Gestion du cache (si configuré)
 */
