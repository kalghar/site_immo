<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Listing;
use App\Entity\User;
use App\Enum\PropertyStatus;
use App\Enum\PropertyType;
use App\Enum\TransactionType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire pour la création et modification des biens immobiliers
 * 
 * Ce formulaire respecte exactement l'énoncé du TP :
 * - Tous les champs obligatoires avec validation
 * - Utilisation des enums pour les types et statuts
 * - Interface utilisateur claire et accessible
 */
class ListingFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ===== INFORMATIONS GÉNÉRALES =====
            
            ->add('title', TextType::class, [
                'label' => 'Titre de l\'annonce',
                'help' => 'Minimum 10 caractères, maximum 100 caractères',
                'attr' => [
                    'placeholder' => 'Ex: Belle maison 4 pièces avec jardin',
                    'class' => 'form-control'
                ]
            ])
            
            ->add('description', TextareaType::class, [
                'label' => 'Description détaillée',
                'help' => 'Minimum 50 caractères. Décrivez le bien en détail',
                'attr' => [
                    'placeholder' => 'Décrivez les caractéristiques, avantages, environnement...',
                    'rows' => 6,
                    'class' => 'form-control'
                ]
            ])
            
            // ===== TYPE D'ANNONCE ET DE BIEN =====
            
            ->add('transactionType', ChoiceType::class, [
                'label' => 'Type d\'annonce',
                'help' => 'Le bien est-il à vendre ou à louer ?',
                'choices' => TransactionType::getChoices(),
                'attr' => [
                    'class' => 'form-select'
                ]
            ])
            
            ->add('propertyType', ChoiceType::class, [
                'label' => 'Type de bien',
                'help' => 'Quel type de bien immobilier ?',
                'choices' => PropertyType::getChoices(),
                'attr' => [
                    'class' => 'form-select'
                ]
            ])
            
            // ===== ADRESSE ET LOCALISATION =====
            
            ->add('address', TextType::class, [
                'label' => 'Adresse complète',
                'required' => false,
                'help' => 'Optionnel mais recommandé pour une meilleure visibilité',
                'attr' => [
                    'placeholder' => 'Ex: 123 Rue de la Paix',
                    'class' => 'form-control'
                ]
            ])
            
            ->add('zipcode', TextType::class, [
                'label' => 'Code postal',
                'help' => 'Format français : 5 chiffres (ex: 75001)',
                'attr' => [
                    'placeholder' => '75001',
                    'class' => 'form-control',
                    'pattern' => '[0-9]{5}',
                    'maxlength' => 5
                ]
            ])
            
            ->add('city', TextType::class, [
                'label' => 'Ville',
                'help' => 'Ville où se trouve le bien',
                'attr' => [
                    'placeholder' => 'Ex: Paris',
                    'class' => 'form-control'
                ]
            ])
            
            // ===== CARACTÉRISTIQUES PHYSIQUES =====
            
            ->add('surface', IntegerType::class, [
                'label' => 'Surface (m²)',
                'help' => 'Surface habitable en mètres carrés',
                'attr' => [
                    'placeholder' => 'Ex: 85',
                    'class' => 'form-control',
                    'min' => 1,
                    'max' => 10000
                ]
            ])
            
            ->add('rooms', IntegerType::class, [
                'label' => 'Nombre de pièces',
                'help' => 'Nombre total de pièces (séjour, cuisine, chambres...)',
                'attr' => [
                    'placeholder' => 'Ex: 4',
                    'class' => 'form-control',
                    'min' => 1,
                    'max' => 50
                ]
            ])
            
            ->add('bedrooms', IntegerType::class, [
                'label' => 'Nombre de chambres',
                'required' => false,
                'help' => 'Optionnel - Nombre de chambres à coucher',
                'attr' => [
                    'placeholder' => 'Ex: 2',
                    'class' => 'form-control',
                    'min' => 0,
                    'max' => 20
                ]
            ])
            
            // ===== PRIX ET DISPONIBILITÉ =====
            
            ->add('price', MoneyType::class, [
                'label' => 'Prix',
                'help' => 'Prix de vente ou loyer mensuel selon le type d\'annonce',
                'currency' => 'EUR',
                'attr' => [
                    'placeholder' => 'Ex: 250000',
                    'class' => 'form-control'
                ]
            ])
            
            ->add('availability', DateType::class, [
                'label' => 'Date de disponibilité',
                'required' => false,
                'help' => 'Optionnel - Quand le bien sera-t-il disponible ?',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            
            // ===== ÉQUIPEMENTS ET STATUT =====
            
            ->add('equipments', TextareaType::class, [
                'label' => 'Équipements',
                'required' => false,
                'help' => 'Optionnel - Liste des équipements (balcon, terrasse, jardin, parking, cave, ascenseur...)',
                'attr' => [
                    'placeholder' => 'Ex: Balcon, Terrasse, Jardin, Parking, Cave, Ascenseur',
                    'rows' => 3,
                    'class' => 'form-control'
                ]
            ])
            
            ->add('status', ChoiceType::class, [
                'label' => 'Statut de publication',
                'help' => 'Brouillon = non visible, Publié = visible par tous',
                'choices' => PropertyStatus::getFormChoices(),
                'attr' => [
                    'class' => 'form-select'
                ]
            ])
            
            // ===== RELATIONS (gérées automatiquement) =====
            
            ->add('category', EntityType::class, [
                'label' => 'Catégorie',
                'help' => 'Sélectionnez la catégorie qui correspond le mieux au bien',
                'class' => Category::class,
                'choice_label' => 'name',
                'attr' => [
                    'class' => 'form-select'
                ]
            ])
        ;
        
        // Supprime les champs qui ne doivent pas être modifiés par l'utilisateur
        $builder->remove('createdAt');
        $builder->remove('updatedAt');
        $builder->remove('owner');
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Listing::class,
            // Validation des données côté serveur
            'validation_groups' => ['Default'],
        ]);
    }
}
