<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Entité Category - Représente les catégories de biens immobiliers
 * 
 * Cette entité permet de classer les annonces par type de bien
 * (Maison, Appartement, Terrain, Local commercial, etc.)
 */
#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Nom de la catégorie (ex: "Maison", "Appartement", "Terrain")
     * 
     * Contrainte : Obligatoire, maximum 100 caractères
     */
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom de la catégorie est obligatoire')]
    #[Assert\Length(
        max: 100,
        maxMessage: 'Le nom de la catégorie ne peut pas dépasser {{ limit }} caractères'
    )]
    private ?string $name = null;

    /**
     * Slug de la catégorie pour les URLs
     * 
     * Exemple : "maison" pour l'URL "/categorie/maison"
     * Contrainte : Obligatoire, unique, maximum 100 caractères
     */
    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank(message: 'Le slug est obligatoire')]
    #[Assert\Length(
        max: 100,
        maxMessage: 'Le slug ne peut pas dépasser {{ limit }} caractères'
    )]
    #[Assert\Regex(
        pattern: '/^[a-z0-9-]+$/',
        message: 'Le slug ne peut contenir que des lettres minuscules, chiffres et tirets'
    )]
    private ?string $slug = null;

    /**
     * Collection des propriétés appartenant à cette catégorie
     * 
     * Relation : Une catégorie peut contenir plusieurs propriétés
     */
    #[ORM\OneToMany(mappedBy: 'category', targetEntity: Listing::class)]
    private Collection $properties;

    /**
     * Date de création de la catégorie
     */
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * Date de dernière modification de la catégorie
     */
    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        // Initialise la collection des propriétés
        $this->properties = new ArrayCollection();
        
        // Définit les dates de création et modification
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Récupère l'identifiant unique de la catégorie
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Récupère le nom de la catégorie
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Définit le nom de la catégorie
     */
    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Récupère le slug de la catégorie
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Définit le slug de la catégorie
     */
    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    /**
     * Récupère la date de création de la catégorie
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Récupère la date de dernière modification de la catégorie
     */
    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * @return Collection<int, Listing>
     * 
     * Récupère la collection des propriétés de cette catégorie
     */
    public function getProperties(): Collection
    {
        return $this->properties;
    }

    /**
     * Ajoute une propriété à cette catégorie
     */
    public function addListing(Listing $listing): static
    {
        if (!$this->properties->contains($listing)) {
            $this->properties->add($listing);
            $listing->setCategory($this);
        }

        return $this;
    }

    /**
     * Supprime une propriété de cette catégorie
     */
    public function removeListing(Listing $listing): static
    {
        if ($this->properties->removeElement($listing)) {
            // Définit la relation à null si c'est l'annonce actuelle
            if ($listing->getCategory() === $this) {
                $listing->setCategory(null);
            }
        }

        return $this;
    }

    /**
     * Méthode appelée avant la mise à jour de l'entité
     * Met à jour automatiquement la date de modification
     */
    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Retourne le nom de la catégorie pour l'affichage
     */
    public function __toString(): string
    {
        return $this->name ?? '';
    }
}
