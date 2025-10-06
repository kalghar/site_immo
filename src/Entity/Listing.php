<?php

namespace App\Entity;

use App\Enum\ListingStatus;
use App\Enum\PropertyType;
use App\Enum\TransactionType;
use App\Repository\ListingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Entité Property - Représente un bien immobilier
 * 
 * Cette entité respecte exactement l'énoncé du TP :
 * - Titre, description, type d'annonce (vente/location)
 * - Type de bien (maison, appartement, terrain...)
 * - Adresse, surface, pièces, prix, disponibilité
 * - Équipements, statut (brouillon/publié)
 * - Propriétaire et catégorie
 */
#[ORM\Entity(repositoryClass: ListingRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Listing
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Titre de l'annonce
     * 
     * Contrainte : Obligatoire, minimum 10 caractères, maximum 100
     * Selon l'énoncé : "Titre (obligatoire, longueur raisonnable)"
     */
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire')]
    #[Assert\Length(
        min: 10,
        max: 100,
        minMessage: 'Le titre doit contenir au moins {{ limit }} caractères',
        maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $title = null;

    /**
     * Description détaillée du bien
     * 
     * Contrainte : Obligatoire, minimum 50 caractères
     * Selon l'énoncé : "Description (obligatoire, texte riche autorisé)"
     */
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description est obligatoire')]
    #[Assert\Length(
        min: 50,
        minMessage: 'La description doit contenir au moins {{ limit }} caractères'
    )]
    private ?string $description = null;

    /**
     * Type d'annonce (vente ou location)
     * 
     * Selon l'énoncé : "Type d'annonce (vente ou location)"
     */
    #[ORM\Column(type: 'string', length: 20, enumType: TransactionType::class)]
    #[Assert\NotBlank(message: 'Le type d\'annonce est obligatoire')]
    private ?TransactionType $transactionType = null;

    /**
     * Type de bien (maison, appartement, terrain, etc.)
     * 
     * Selon l'énoncé : "Type de bien (liste contrôlée : maison, appartement, terrain...)"
     */
    #[ORM\Column(type: 'string', length: 50, enumType: PropertyType::class)]
    #[Assert\NotBlank(message: 'Le type de bien est obligatoire')]
    private ?PropertyType $propertyType = null;

    /**
     * Adresse complète du bien
     * 
     * Selon l'énoncé : "Adresse (au minimum ville et code postal ; adresse complète facultative)"
     */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    /**
     * Code postal du bien
     * 
     * Contrainte : Obligatoire, format français (5 chiffres)
     * Selon l'énoncé : "Adresse (au minimum ville et code postal)"
     */
    #[ORM\Column(length: 5)]
    #[Assert\NotBlank(message: 'Le code postal est obligatoire')]
    #[Assert\Regex(
        pattern: '/^[0-9]{5}$/',
        message: 'Le code postal doit contenir exactement 5 chiffres'
    )]
    private ?string $zipcode = null;

    /**
     * Ville du bien
     * 
     * Contrainte : Obligatoire, maximum 100 caractères
     * Selon l'énoncé : "Adresse (au minimum ville et code postal)"
     */
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'La ville est obligatoire')]
    #[Assert\Length(
        max: 100,
        maxMessage: 'La ville ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $city = null;

    /**
     * Surface du bien en m²
     * 
     * Contrainte : Obligatoire, valeur strictement positive
     * Selon l'énoncé : "Surface habitable (nombre positif, en m²)"
     */
    #[ORM\Column]
    #[Assert\NotBlank(message: 'La surface est obligatoire')]
    #[Assert\Positive(message: 'La surface doit être strictement positive')]
    #[Assert\Range(
        min: 1,
        max: 10000,
        notInRangeMessage: 'La surface doit être comprise entre {{ min }} et {{ max }} m²'
    )]
    private ?int $surface = null;

    /**
     * Nombre de pièces du bien
     * 
     * Contrainte : Obligatoire, entier positif
     * Selon l'énoncé : "Nombre de pièces (entier positif)"
     */
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le nombre de pièces est obligatoire')]
    #[Assert\Positive(message: 'Le nombre de pièces doit être strictement positif')]
    #[Assert\Range(
        min: 1,
        max: 50,
        notInRangeMessage: 'Le nombre de pièces doit être compris entre {{ min }} et {{ max }}'
    )]
    private ?int $rooms = null;

    /**
     * Nombre de chambres du bien
     * 
     * Contrainte : Optionnel, entier positif
     */
    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero(message: 'Le nombre de chambres doit être positif ou zéro')]
    private ?int $bedrooms = null;

    /**
     * Prix du bien
     * 
     * Contrainte : Obligatoire, valeur strictement positive
     * Selon l'énoncé : "Prix (nombre positif ; pour une location, préciser si le prix est au mois)"
     */
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le prix est obligatoire')]
    #[Assert\Positive(message: 'Le prix doit être strictement positif')]
    #[Assert\Range(
        min: 1,
        max: 10000000,
        notInRangeMessage: 'Le prix doit être compris entre {{ min }} et {{ max }} €'
    )]
    private ?float $price = null;

    /**
     * Date de disponibilité du bien
     * 
     * Selon l'énoncé : "Disponibilité (date ou mention 'immédiate')"
     */
    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\GreaterThanOrEqual(
        'today',
        message: 'La date de disponibilité ne peut pas être dans le passé'
    )]
    private ?\DateTimeInterface $availability = null;

    /**
     * Équipements du bien
     * 
     * Selon l'énoncé : "Équipements (liste facultative : balcon, terrasse, jardin, parking, cave, ascenseur...)"
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $equipments = null;

    /**
     * Statut de l'annonce
     * 
     * Selon l'énoncé : "Statut de publication (brouillon, publié)"
     */
    #[ORM\Column(type: 'string', length: 20, enumType: ListingStatus::class)]
    private ListingStatus $status;

    /**
     * Date de création de l'annonce
     * 
     * Selon l'énoncé : "Date de création / de mise à jour (gérées automatiquement)"
     */
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * Date de dernière modification de l'annonce
     * 
     * Selon l'énoncé : "Date de création / de mise à jour (gérées automatiquement)"
     */
    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    /**
     * Propriétaire du bien (relation avec User)
     * 
     * Relation : Many-to-One (Plusieurs biens peuvent appartenir à un utilisateur)
     * Selon l'énoncé : "Propriétaire (référence à un utilisateur)"
     */
    #[ORM\ManyToOne(inversedBy: 'properties')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le propriétaire est obligatoire')]
    private ?User $owner = null;

    /**
     * Catégorie du bien (relation avec Category)
     * 
     * Relation : Many-to-One (Plusieurs biens peuvent appartenir à une catégorie)
     * Selon l'énoncé : "Relation entre Annonce et Catégorie (une annonce appartient à une catégorie)"
     */
    #[ORM\ManyToOne(inversedBy: 'properties')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'La catégorie est obligatoire')]
    private ?Category $category = null;

    /**
     * Photos du bien (relation avec Photo)
     * 
     * Relation : One-to-Many (Un bien peut avoir plusieurs photos)
     * Selon l'énoncé : "Relation : plusieurs photos pour une annonce ; possibilité d'une photo 'principale'"
     */
    #[ORM\OneToMany(mappedBy: 'listing', targetEntity: Photo::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $photos;

    public function __construct()
    {
        // Initialise la collection des photos
        $this->photos = new ArrayCollection();
        
        // Définit les dates de création et modification
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
        
        // Définit le statut par défaut selon l'énoncé
        $this->status = ListingStatus::DRAFT;
    }

    // ===== GETTERS ET SETTERS =====

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getTransactionType(): ?TransactionType
    {
        return $this->transactionType;
    }

    public function setTransactionType(TransactionType $transactionType): static
    {
        $this->transactionType = $transactionType;
        return $this;
    }

    public function getPropertyType(): ?PropertyType
    {
        return $this->propertyType;
    }

    public function setPropertyType(PropertyType $propertyType): static
    {
        $this->propertyType = $propertyType;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getZipcode(): ?string
    {
        return $this->zipcode;
    }

    public function setZipcode(string $zipcode): static
    {
        $this->zipcode = $zipcode;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;
        return $this;
    }

    public function getSurface(): ?int
    {
        return $this->surface;
    }

    public function setSurface(int $surface): static
    {
        $this->surface = $surface;
        return $this;
    }

    public function getRooms(): ?int
    {
        return $this->rooms;
    }

    public function setRooms(int $rooms): static
    {
        $this->rooms = $rooms;
        return $this;
    }

    public function getBedrooms(): ?int
    {
        return $this->bedrooms;
    }

    public function setBedrooms(?int $bedrooms): static
    {
        $this->bedrooms = $bedrooms;
        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getAvailability(): ?\DateTimeInterface
    {
        return $this->availability;
    }

    public function setAvailability(?\DateTimeInterface $availability): static
    {
        $this->availability = $availability;
        return $this;
    }

    public function getEquipments(): ?string
    {
        return $this->equipments;
    }

    public function setEquipments(?string $equipments): static
    {
        $this->equipments = $equipments;
        return $this;
    }

    public function getStatus(): ?ListingStatus
    {
        return $this->status;
    }

    public function setStatus(ListingStatus $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;
        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }

    /**
     * @return Collection<int, Photo>
     */
    public function getPhotos(): Collection
    {
        return $this->photos;
    }

    public function addPhoto(Photo $photo): static
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setListing($this);
        }

        return $this;
    }

    public function removePhoto(Photo $photo): static
    {
        if ($this->photos->removeElement($photo)) {
            if ($photo->getListing() === $this) {
                $photo->setListing(null);
            }
        }

        return $this;
    }

    // ===== MÉTHODES UTILITAIRES =====

    /**
     * Récupère la photo principale (première photo par ordre de poids)
     * 
     * Selon l'énoncé : "possibilité d'une photo 'principale'"
     */
    public function getMainPhoto(): ?Photo
    {
        if ($this->photos->isEmpty()) {
            return null;
        }

        // Trie les photos par ordre d'affichage et retourne la première
        $photos = $this->photos->toArray();
        usort($photos, function(Photo $a, Photo $b) {
            return $a->getDisplayOrder() <=> $b->getDisplayOrder();
        });

        return $photos[0];
    }

    /**
     * Vérifie si l'annonce est publiée
     * 
     * Selon l'énoncé : "Statut de publication (brouillon, publié)"
     */
    public function isPublished(): bool
    {
        return $this->status === ListingStatus::PUBLISHED;
    }

    /**
     * Vérifie si l'annonce est en brouillon
     * 
     * Selon l'énoncé : "Statut de publication (brouillon, publié)"
     */
    public function isDraft(): bool
    {
        return $this->status === ListingStatus::DRAFT;
    }

    /**
     * Formate le prix pour l'affichage
     * 
     * Selon l'énoncé : "Prix (nombre positif ; pour une location, préciser si le prix est au mois)"
     */
    public function getFormattedPrice(): string
    {
        $formattedPrice = number_format($this->price, 0, ',', ' ') . ' €';
        
        if ($this->transactionType === TransactionType::LOCATION) {
            $formattedPrice .= '/mois';
        }
        
        return $formattedPrice;
    }

    /**
     * Méthode appelée avant la mise à jour de l'entité
     * Met à jour automatiquement la date de modification
     * 
     * Selon l'énoncé : "Date de création / de mise à jour (gérées automatiquement)"
     */
    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Retourne le titre de la propriété pour l'affichage
     */
    public function __toString(): string
    {
        return $this->title ?? '';
    }
}
