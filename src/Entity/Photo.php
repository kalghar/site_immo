<?php

namespace App\Entity;

use App\Repository\PhotoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Entité Photo - Représente une photo d'un bien immobilier
 * 
 * Cette entité stocke les informations des photos associées aux biens
 * avec gestion de l'ordre d'affichage et des métadonnées
 */
#[ORM\Entity(repositoryClass: PhotoRepository::class)]
class Photo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Nom du fichier photo stocké sur le serveur
     * 
     * Contrainte : Obligatoire, maximum 255 caractères
     */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom du fichier est obligatoire')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le nom du fichier ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $name = null;

    /**
     * Texte alternatif pour l'accessibilité et le SEO
     * 
     * Contrainte : Obligatoire, maximum 255 caractères
     */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le texte alternatif est obligatoire')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le texte alternatif ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $alt = null;

    /**
     * Ordre d'affichage de la photo
     * 
     * Plus l'ordre est petit, plus la photo s'affiche en premier
     * Contrainte : Obligatoire, entier positif
     */
    #[ORM\Column]
    #[Assert\NotBlank(message: 'L\'ordre d\'affichage est obligatoire')]
    #[Assert\PositiveOrZero(message: 'L\'ordre d\'affichage doit être positif ou zéro')]
    private ?int $displayOrder = 0;

    /**
     * Indique si cette photo est la photo principale
     * 
     * Une seule photo par bien peut être marquée comme principale
     */
    #[ORM\Column]
    private bool $isMain = false;

    /**
     * Légende de la photo (optionnelle)
     * 
     * Description courte de la photo pour l'accessibilité
     */
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(
        max: 255,
        maxMessage: 'La légende ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $caption = null;

    /**
     * Bien immobilier auquel appartient cette photo
     * 
     * Relation : Many-to-One (Plusieurs photos peuvent appartenir à un bien)
     */
    #[ORM\ManyToOne(inversedBy: 'photos')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Le bien immobilier est obligatoire')]
    private ?Listing $listing = null;

    /**
     * Date de téléchargement de la photo
     */
    #[ORM\Column]
    private ?\DateTimeImmutable $uploadedAt = null;

    /**
     * Taille du fichier en octets
     * 
     * Contrainte : Optionnel, entier positif
     */
    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero(message: 'La taille doit être positive ou zéro')]
    private ?int $size = null;

    /**
     * Type MIME du fichier (ex: image/jpeg, image/png)
     * 
     * Contrainte : Optionnel, maximum 100 caractères
     */
    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(
        max: 100,
        maxMessage: 'Le type MIME ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $mimeType = null;

    public function __construct()
    {
        // Définit la date de téléchargement
        $this->uploadedAt = new \DateTimeImmutable();
        
        // Définit le poids par défaut
        $this->displayOrder = 0;
    }

    // Getters et Setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getAlt(): ?string
    {
        return $this->alt;
    }

    public function setAlt(string $alt): static
    {
        $this->alt = $alt;
        return $this;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->displayOrder;
    }

    public function setDisplayOrder(int $displayOrder): static
    {
        $this->displayOrder = $displayOrder;
        return $this;
    }

    public function isMain(): bool
    {
        return $this->isMain;
    }

    public function setIsMain(bool $isMain): static
    {
        $this->isMain = $isMain;
        return $this;
    }

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    public function setCaption(?string $caption): static
    {
        $this->caption = $caption;
        return $this;
    }

    public function getListing(): ?Listing
    {
        return $this->listing;
    }

    public function setListing(?Listing $listing): static
    {
        $this->listing = $listing;
        return $this;
    }

    public function getUploadedAt(): ?\DateTimeImmutable
    {
        return $this->uploadedAt;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): static
    {
        $this->size = $size;
        return $this;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(?string $mimeType): static
    {
        $this->mimeType = $mimeType;
        return $this;
    }

    /**
     * Formate la taille du fichier pour l'affichage
     * 
     * @return string Taille formatée (ex: "1.5 MB")
     */
    public function getFormattedSize(): string
    {
        if ($this->size === null) {
            return 'Taille inconnue';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Vérifie si la photo est une image valide
     * 
     * @return bool True si c'est une image valide
     */
    public function isValidImage(): bool
    {
        if ($this->mimeType === null) {
            return false;
        }

        $validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        return in_array($this->mimeType, $validTypes);
    }

    /**
     * Retourne le nom du fichier pour l'affichage
     */
    public function __toString(): string
    {
        return $this->name ?? '';
    }
}
