<?php

namespace App\Enum;

/**
 * Enum pour les types de biens immobiliers
 * 
 * Selon l'énoncé du TP : "Type de bien (liste contrôlée : maison, appartement, terrain...)"
 * Cet enum est simplifié pour respecter exactement les exigences
 */
enum PropertyType: string
{
    // ===== TYPES DE BIENS (selon l'énoncé) =====
    
    /**
     * Maison individuelle ou mitoyenne
     */
    case MAISON = 'maison';
    
    /**
     * Appartement dans un immeuble
     */
    case APPARTEMENT = 'appartement';
    
    /**
     * Terrain constructible ou non
     */
    case TERRAIN = 'terrain';
    
    /**
     * Local commercial
     */
    case LOCAL_COMMERCIAL = 'local_commercial';
    
    /**
     * Bureau ou espace de travail
     */
    case BUREAU = 'bureau';

    // ===== MÉTHODES UTILITAIRES =====
    
    /**
     * Récupère le label français du type
     */
    public function getLabel(): string
    {
        return match($this) {
            self::MAISON => 'Maison',
            self::APPARTEMENT => 'Appartement',
            self::TERRAIN => 'Terrain',
            self::LOCAL_COMMERCIAL => 'Local commercial',
            self::BUREAU => 'Bureau',
        };
    }
    
    /**
     * Récupère l'icône Font Awesome associée
     */
    public function getIcon(): string
    {
        return match($this) {
            self::MAISON => 'fas fa-home',
            self::APPARTEMENT => 'fas fa-building',
            self::TERRAIN => 'fas fa-map',
            self::LOCAL_COMMERCIAL => 'fas fa-store',
            self::BUREAU => 'fas fa-briefcase',
        };
    }
    
    /**
     * Récupère la couleur Bootstrap associée
     */
    public function getColor(): string
    {
        return match($this) {
            self::MAISON => 'primary',
            self::APPARTEMENT => 'info',
            self::TERRAIN => 'success',
            self::LOCAL_COMMERCIAL => 'danger',
            self::BUREAU => 'primary',
        };
    }
    
    /**
     * Vérifie si le type est résidentiel
     */
    public function isResidential(): bool
    {
        return in_array($this, [
            self::MAISON,
            self::APPARTEMENT,
            self::TERRAIN
        ]);
    }
    
    /**
     * Vérifie si le type est commercial
     */
    public function isCommercial(): bool
    {
        return in_array($this, [
            self::LOCAL_COMMERCIAL,
            self::BUREAU
        ]);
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
}
