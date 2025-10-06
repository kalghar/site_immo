<?php

namespace App\Enum;

/**
 * Enum pour les types de transaction immobilière
 * 
 * Selon l'énoncé du TP : "Type d'annonce (vente ou location)"
 * Cet enum est simplifié pour respecter exactement les exigences
 */
enum TransactionType: string
{
    // ===== TYPES DE TRANSACTION (selon l'énoncé) =====
    
    /**
     * Vente - Le bien est à vendre
     */
    case VENTE = 'vente';
    
    /**
     * Location - Le bien est à louer
     */
    case LOCATION = 'location';

    // ===== MÉTHODES UTILITAIRES =====
    
    /**
     * Récupère le label français du type de transaction
     */
    public function getLabel(): string
    {
        return match($this) {
            self::VENTE => 'Vente',
            self::LOCATION => 'Location',
        };
    }
    
    /**
     * Récupère l'icône Font Awesome associée
     */
    public function getIcon(): string
    {
        return match($this) {
            self::VENTE => 'fas fa-handshake',
            self::LOCATION => 'fas fa-calendar-alt',
        };
    }
    
    /**
     * Récupère la couleur Bootstrap associée
     */
    public function getColor(): string
    {
        return match($this) {
            self::VENTE => 'success',
            self::LOCATION => 'info',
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
     * Vérifie si c'est une vente
     */
    public function isVente(): bool
    {
        return $this === self::VENTE;
    }
    
    /**
     * Vérifie si c'est une location
     */
    public function isLocation(): bool
    {
        return $this === self::LOCATION;
    }
    
    /**
     * Récupère le texte d'affichage du prix
     */
    public function getPriceLabel(): string
    {
        return match($this) {
            self::VENTE => 'Prix de vente',
            self::LOCATION => 'Loyer mensuel',
        };
    }
    
    /**
     * Récupère l'unité de prix
     */
    public function getPriceUnit(): string
    {
        return match($this) {
            self::VENTE => '€',
            self::LOCATION => '€/mois',
        };
    }
    
    /**
     * Récupère tous les types avec leurs labels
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
     * Récupère les types pour les formulaires de création/modification
     */
    public static function getFormChoices(): array
    {
        return [
            self::VENTE->getLabel() => self::VENTE->value,
            self::LOCATION->getLabel() => self::LOCATION->value,
        ];
    }
}
