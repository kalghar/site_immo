<?php

/**
 * Entité User - Gestion des utilisateurs de l'application
 * 
 * Cette entité représente un utilisateur dans le système.
 * Elle utilise les attributs PHP 8+ pour le mapping Doctrine ORM.
 * 
 * Fonctionnalités incluses :
 * - Authentification et sécurité
 * - Validation des données
 * - Relations avec d'autres entités (futures)
 * - Gestion des rôles et permissions
 * 
 * @package App\Entity
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Entity;

// Import des classes Doctrine ORM
use App\Repository\UserRepository;                    // Repository personnalisé pour les requêtes
use Doctrine\Common\Collections\ArrayCollection;      // Collection pour les relations
use Doctrine\Common\Collections\Collection;           // Interface de collection
use Doctrine\ORM\Mapping as ORM;                      // Mapping Doctrine ORM
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;  // Interface pour l'authentification par mot de passe
use Symfony\Component\Security\Core\User\UserInterface;                       // Interface de base pour les utilisateurs Symfony
use Symfony\Component\Validator\Constraints as Assert;                        // Contraintes de validation
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;               // Contrainte d'unicité

    /**
     * Class User
     * 
     * Cette entité est mappée à la table 'user' dans la base de données.
     * Elle implémente les interfaces nécessaires pour l'authentification Symfony.
     */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\HasLifecycleCallbacks]
#[Assert\UniqueEntity(fields: ['email'], message: 'Cette adresse email est déjà utilisée')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * Identifiant unique de l'utilisateur
     * 
     * Cette propriété est :
     * - Auto-générée par la base de données
     * - Unique pour chaque utilisateur
     * - Utilisée comme clé primaire
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * Adresse email de l'utilisateur
     * 
     * Cette propriété est :
     * - Unique dans la base de données
     * - Utilisée pour l'authentification
     * - Validée avec des contraintes Symfony
     */
    #[ORM\Column(type: 'string', length: 180, unique: true)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire')]
    #[Assert\Email(message: 'L\'email \'{{ value }}\' n\'est pas valide')]
    #[Assert\Length(max: 180, maxMessage: 'L\'email ne peut pas dépasser {{ limit }} caractères')]
    private ?string $email = null;

    /**
     * Rôles de l'utilisateur dans l'application
     * 
     * Cette propriété stocke un tableau JSON des rôles.
     * Par défaut, chaque utilisateur a le rôle 'ROLE_USER'.
     * Les rôles sont utilisés pour la gestion des permissions.
     */
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    /**
     * Hash du mot de passe de l'utilisateur
     * 
     * Cette propriété stocke le mot de passe crypté.
     * Le mot de passe en clair n'est JAMAIS stocké en base.
     * La valeur est gérée par le composant Security de Symfony.
     */
    #[ORM\Column(type: 'string')]
    private ?string $password = null;

    /**
     * Prénom de l'utilisateur
     */
    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères', maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères')]
    #[Assert\Regex(pattern: '/^[a-zA-ZÀ-ÿ\s\'-]+$/', message: 'Le prénom ne peut contenir que des lettres, espaces, tirets et apostrophes')]
    private ?string $firstName = null;

    /**
     * Nom de famille de l'utilisateur
     */
    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank(message: 'Le nom de famille est obligatoire')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom de famille doit contenir au moins {{ limit }} caractères', maxMessage: 'Le nom de famille ne peut pas dépasser {{ limit }} caractères')]
    #[Assert\Regex(pattern: '/^[a-zA-ZÀ-ÿ\s\'-]+$/', message: 'Le nom de famille ne peut contenir que des lettres, espaces, tirets et apostrophes')]
    private ?string $lastName = null;

    /**
     * Date de création du compte utilisateur
     * 
     * Cette propriété est automatiquement définie lors de la création
     * de l'entité grâce au callback #[ORM\PrePersist]
     */
    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * Date de dernière modification du compte utilisateur
     * 
     * Cette propriété est automatiquement mise à jour lors de la modification
     * de l'entité grâce au callback #[ORM\PreUpdate]
     */
    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $updatedAt = null;

    /**
     * Indique si le compte utilisateur est actif
     * 
     * Un compte inactif ne peut pas se connecter à l'application.
     * Utile pour désactiver temporairement un compte.
     */
    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    /**
     * Collection des biens immobiliers appartenant à cet utilisateur
     * 
     * Relation : One-to-Many (Un utilisateur peut avoir plusieurs biens immobiliers)
     * Cette relation permet à un utilisateur d'être propriétaire de plusieurs annonces
     */
    #[ORM\OneToMany(mappedBy: 'owner', targetEntity: Listing::class)]
    private Collection $properties;

    // ===== CONSTRUCTEUR =====
    
    /**
     * Constructeur de l'entité User
     * 
     * Initialise les valeurs par défaut :
     * - Rôle par défaut : ROLE_USER
     * - Compte actif par défaut
     * - Date de création
     */
    public function __construct()
    {
        // Chaque utilisateur a au minimum le rôle ROLE_USER
        $this->roles = ['ROLE_USER'];
        
        // Le compte est actif par défaut
        $this->isActive = true;
        
        // Initialise la collection des propriétés
        $this->properties = new ArrayCollection();
        
        // Date de création automatique
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    // ===== CALLBACKS DE CYCLE DE VIE =====
    
    /**
     * Callback exécuté avant la persistance en base de données
     * 
     * Définit automatiquement la date de création si elle n'est pas définie.
     * 
     * @ORM\PrePersist
     */
    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Callback exécuté avant la mise à jour en base de données
     * 
     * Met à jour automatiquement la date de modification.
     * 
     * @ORM\PreUpdate
     */
    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    // ===== GETTERS ET SETTERS =====
    
    /**
     * Récupère l'identifiant unique de l'utilisateur
     * 
     * @return int|null L'ID de l'utilisateur ou null si pas encore persisté
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Récupère l'adresse email de l'utilisateur
     * 
     * @return string|null L'email de l'utilisateur
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Définit l'adresse email de l'utilisateur
     * 
     * @param string $email La nouvelle adresse email
     * @return self L'instance courante pour le chaînage
     */
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    /**
     * Récupère l'identifiant unique de l'utilisateur pour l'authentification
     * 
     * Cette méthode est requise par l'interface UserInterface.
     * Elle retourne l'email comme identifiant unique.
     * 
     * @return string L'email de l'utilisateur
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * Récupère les rôles de l'utilisateur
     * 
     * Cette méthode est requise par l'interface UserInterface.
     * Elle garantit que chaque utilisateur a au moins le rôle ROLE_USER.
     * 
     * @return array Les rôles de l'utilisateur
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // Garantit que chaque utilisateur a au moins ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * Définit les rôles de l'utilisateur
     * 
     * @param array $roles Les nouveaux rôles
     * @return self L'instance courante pour le chaînage
     */
    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
        return $this;
    }

    /**
     * Récupère le hash du mot de passe
     * 
     * Cette méthode est requise par l'interface PasswordAuthenticatedUserInterface.
     * 
     * @return string Le hash du mot de passe
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Définit le hash du mot de passe
     * 
     * @param string $password Le hash du mot de passe
     * @return self L'instance courante pour le chaînage
     */
    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    /**
     * Efface les données sensibles de l'utilisateur
     * 
     * Cette méthode est requise par l'interface UserInterface.
     * Elle est appelée lors de la déconnexion pour nettoyer les données sensibles.
     * 
     * @return void
     */
    public function eraseCredentials(): void
    {
        // Si vous stockez des données temporaires sensibles sur l'utilisateur,
        // effacez-les ici. Cette méthode est appelée lors de la déconnexion.
        // Exemple : $this->plainPassword = null;
    }

    /**
     * Récupère le prénom de l'utilisateur
     * 
     * @return string|null Le prénom de l'utilisateur
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    /**
     * Définit le prénom de l'utilisateur
     * 
     * @param string $firstName Le nouveau prénom
     * @return self L'instance courante pour le chaînage
     */
    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    /**
     * Récupère le nom de famille de l'utilisateur
     * 
     * @return string|null Le nom de famille de l'utilisateur
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * Définit le nom de famille de l'utilisateur
     * 
     * @param string $lastName Le nouveau nom de famille
     * @return self L'instance courante pour le chaînage
     */
    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;
        return $this;
    }

    /**
     * Récupère la date de création du compte
     * 
     * @return \DateTimeImmutable|null La date de création
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Récupère la date de dernière modification
     * 
     * @return \DateTimeImmutable|null La date de modification
     */
    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * Vérifie si le compte utilisateur est actif
     * 
     * @return bool True si le compte est actif, false sinon
     */
    public function isActive(): bool
    {
        return $this->isActive;
    }

    /**
     * Définit le statut actif/inactif du compte
     * 
     * @param bool $isActive Le nouveau statut
     * @return self L'instance courante pour le chaînage
     */
    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }

    // ===== MÉTHODES UTILITAIRES =====
    
    /**
     * Récupère le nom complet de l'utilisateur
     * 
     * @return string Le nom complet (prénom + nom)
     */
    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    /**
     * Vérifie si l'utilisateur a un rôle spécifique
     * 
     * @param string $role Le rôle à vérifier
     * @return bool True si l'utilisateur a le rôle, false sinon
     */
    public function hasRole(string $role): bool
    {
        return in_array($role, $this->getRoles(), true);
    }

    /**
     * Ajoute un rôle à l'utilisateur
     * 
     * @param string $role Le rôle à ajouter
     * @return self L'instance courante pour le chaînage
     */
    public function addRole(string $role): self
    {
        if (!$this->hasRole($role)) {
            $this->roles[] = $role;
        }
        return $this;
    }

    /**
     * Supprime un rôle de l'utilisateur
     * 
     * @param string $role Le rôle à supprimer
     * @return self L'instance courante pour le chaînage
     */
    public function removeRole(string $role): self
    {
        $key = array_search($role, $this->roles, true);
        if ($key !== false) {
            unset($this->roles[$key]);
            $this->roles = array_values($this->roles); // Réindexe le tableau
        }
        return $this;
    }

    /**
     * @return Collection<int, Listing>
     * 
     * Récupère la collection des annonces de cet utilisateur
     */
    public function getProperties(): Collection
    {
        return $this->properties;
    }

    /**
     * Ajoute un bien immobilier à cet utilisateur
     */
    public function addListing(Listing $listing): self
    {
        if (!$this->properties->contains($listing)) {
            $this->properties->add($listing);
            $listing->setOwner($this);
        }

        return $this;
    }

    /**
     * Supprime un bien immobilier de cet utilisateur
     */
    public function removeListing(Listing $listing): self
    {
        if ($this->properties->removeElement($listing)) {
            // Définit la relation à null si c'est l'annonce actuelle
            if ($listing->getOwner() === $this) {
                $listing->setOwner(null);
            }
        }

        return $this;
    }

    /**
     * Vérifie si l'utilisateur a des biens immobiliers
     */
    public function hasProperties(): bool
    {
        return !$this->properties->isEmpty();
    }

    /**
     * Compte le nombre de biens immobiliers de l'utilisateur
     */
    public function getPropertiesCount(): int
    {
        return $this->properties->count();
    }

    /**
     * Représentation textuelle de l'utilisateur
     * 
     * Utile pour le débogage et l'affichage dans les logs.
     * 
     * @return string Représentation de l'utilisateur
     */
    public function __toString(): string
    {
        return $this->getFullName() . ' (' . $this->email . ')';
    }
}

/**
 * NOTES IMPORTANTES SUR CETTE ENTITÉ :
 * 
 * 1. SÉCURITÉ :
 *    - Mot de passe toujours hashé, jamais en clair
 *    - Validation des données avec contraintes Symfony
 *    - Gestion des rôles avec vérifications
 * 
 * 2. PERFORMANCE :
 *    - Index sur l'email (unique)
 *    - Callbacks de cycle de vie optimisés
 *    - Relations futures à configurer avec soin
 * 
 * 3. MAINTENANCE :
 *    - Code entièrement documenté
 *    - Méthodes utilitaires incluses
 *    - Structure extensible pour de futures fonctionnalités
 * 
 * 4. VALIDATION :
 *    - Contraintes sur tous les champs importants
 *    - Messages d'erreur en français
 *    - Validation des formats (email, regex)
 * 
 * 5. INTERFACES IMPLÉMENTÉES :
 *    - UserInterface : Interface de base pour les utilisateurs Symfony
 *    - PasswordAuthenticatedUserInterface : Gestion des mots de passe
 */
