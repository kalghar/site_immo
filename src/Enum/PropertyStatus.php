<?php

namespace App\Enum;

/**
 * Enum pour les statuts de publication des biens immobiliers
 * 
 * Selon l'énoncé du TP : "Statut de publication (brouillon, publié)"
 * Cet enum est simplifié pour respecter exactement les exigences
 */
enum PropertyStatus: string
{
    // ===== STATUTS DE PUBLICATION (selon l'énoncé) =====
    
    /**
     * Brouillon - Non visible publiquement
     * L'utilisateur peut encore modifier l'annonce
     */
    case BROUILLON = 'brouillon';
    
    /**
     * Publié - Visible par tous les visiteurs
     * L'annonce est en ligne et peut recevoir des visites
     */
    case PUBLIE = 'publié';

    // ===== MÉTHODES UTILITAIRES =====
    
    /**
     * Récupère le label français du statut
     */
    public function getLabel(): string
    {
        return match($this) {
            self::BROUILLON => 'Brouillon',
            self::PUBLIE => 'Publié',
        };
    }
    
    /**
     * Récupère l'icône Font Awesome associée
     */
    public function getIcon(): string
    {
        return match($this) {
            self::BROUILLON => 'fas fa-edit',
            self::PUBLIE => 'fas fa-check-circle',
        };
    }
    
    /**
     * Récupère la couleur Bootstrap associée
     */
    public function getColor(): string
    {
        return match($this) {
            self::BROUILLON => 'warning',
            self::PUBLIE => 'success',
        };
    }
    
    /**
     * Récupère la classe CSS Bootstrap pour le badge
     */
    public function getBadgeClass(): string
    {
        return 'bg-' . $this->getColor();
    }
    
    /**
     * Vérifie si le statut est visible publiquement
     */
    public function isPubliclyVisible(): bool
    {
        return $this === self::PUBLIE;
    }
    
    /**
     * Vérifie si le statut permet la modification
     */
    public function isEditable(): bool
    {
        return $this === self::BROUILLON;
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
    
    /**
     * Récupère les statuts pour les formulaires de création/modification
     */
    public static function getFormChoices(): array
    {
        return [
            self::BROUILLON->getLabel() => self::BROUILLON->value,
            self::PUBLIE->getLabel() => self::PUBLIE->value,
        ];
    }
}
