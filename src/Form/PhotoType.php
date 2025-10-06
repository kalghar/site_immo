<?php

namespace App\Form;

use App\Entity\Photo;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

/**
 * Formulaire pour l'ajout et la modification de photos
 * Inclut la validation des fichiers uploadés et des champs de métadonnées
 */
class PhotoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                'label' => 'Photo',
                'mapped' => false, // Ne pas mapper directement à l'entité
                'required' => true,
                'constraints' => [
                    new File([
                        'maxSize' => '10M', // Taille maximale : 10 Mo
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif'
                        ],
                        'mimeTypesMessage' => 'Veuillez uploader une image valide (JPEG, PNG, WebP ou GIF)',
                        'maxSizeMessage' => 'L\'image ne doit pas dépasser 10 Mo',
                        'disallowEmptyMessage' => 'Veuillez sélectionner un fichier'
                    ])
                ],
                'attr' => [
                    'accept' => 'image/*',
                    'class' => 'form-control'
                ]
            ])
            ->add('alt', TextType::class, [
                'label' => 'Texte alternatif (obligatoire)',
                'required' => true,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le texte alternatif ne doit pas dépasser 255 caractères'
                    ])
                ],
                'attr' => [
                    'placeholder' => 'Description de la photo pour l\'accessibilité...',
                    'class' => 'form-control'
                ]
            ])
            ->add('caption', TextType::class, [
                'label' => 'Légende (optionnel)',
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'La légende ne doit pas dépasser 255 caractères'
                    ])
                ],
                'attr' => [
                    'placeholder' => 'Description de la photo...',
                    'class' => 'form-control'
                ]
            ])
            ->add('displayOrder', IntegerType::class, [
                'label' => 'Ordre d\'affichage',
                'required' => true,
                'constraints' => [
                    new PositiveOrZero([
                        'message' => 'L\'ordre d\'affichage doit être positif ou nul'
                    ])
                ],
                'attr' => [
                    'min' => 0,
                    'class' => 'form-control'
                ]
            ])
            ->add('isMain', CheckboxType::class, [
                'label' => 'Photo principale',
                'required' => false,
                'attr' => [
                    'class' => 'form-check-input'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Photo::class,
        ]);
    }
}
