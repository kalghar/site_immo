<?php

namespace App\Enum;

/**
 * Enum pour les statuts des annonces
 * 
 * Selon l'énoncé du TP : "Statut de publication (brouillon, publié)"
 */
enum ListingStatus: string
{
    // ===== STATUTS D'ANNONCE =====
    
    /**
     * Annonce en brouillon (non visible publiquement)
     */
    case DRAFT = 'brouillon';
    
    /**
     * Annonce publiée (visible publiquement)
     */
    case PUBLISHED = 'publié';

    // ===== MÉTHODES UTILITAIRES =====
    
    /**
     * Récupère le label français du statut
     */
    public function getLabel(): string
    {
        return match($this) {
            self::DRAFT => 'Brouillon',
            self::PUBLISHED => 'Publié',
        };
    }
    
    /**
     * Récupère l'icône Font Awesome associée
     */
    public function getIcon(): string
    {
        return match($this) {
            self::DRAFT => 'fas fa-edit',
            self::PUBLISHED => 'fas fa-check-circle',
        };
    }
    
    /**
     * Récupère la couleur Bootstrap associée
     */
    public function getColor(): string
    {
        return match($this) {
            self::DRAFT => 'warning',
            self::PUBLISHED => 'success',
        };
    }
    
    /**
     * Vérifie si l'annonce est visible publiquement
     */
    public function isPublic(): bool
    {
        return $this === self::PUBLISHED;
    }
    
    /**
     * Récupère tous les statuts avec leurs labels
     */
    public static function getChoices(): array
    {
        $choices = [];
        foreach (self::cases() as $case) {
            $choices[$case->getLabel()] = $case->value;
        }
        return $choices;
    }
}
