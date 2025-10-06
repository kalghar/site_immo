<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Formulaire de contact selon l'énoncé du TP
 * 
 * L'énoncé demande : "Contact : formulaire (nom, email, sujet, message) + accusé de réception à l'écran"
 * 
 * Ce formulaire n'est pas lié à une entité, il sert juste à collecter les informations
 * et afficher un message de confirmation.
 */
class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ===== NOM =====
            ->add('name', TextType::class, [
                'label' => 'Votre nom',
                'help' => 'Votre nom complet',
                'attr' => [
                    'placeholder' => 'Ex: Jean Dupont',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Votre nom est obligatoire'
                    ]),
                    new Assert\Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'Votre nom doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Votre nom ne peut pas dépasser {{ limit }} caractères'
                    ])
                ]
            ])
            
            // ===== EMAIL =====
            ->add('email', EmailType::class, [
                'label' => 'Votre email',
                'help' => 'Votre adresse email pour la réponse',
                'attr' => [
                    'placeholder' => 'Ex: jean.dupont@email.com',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Votre email est obligatoire'
                    ]),
                    new Assert\Email([
                        'message' => 'Votre email n\'est pas valide'
                    ])
                ]
            ])
            
            // ===== SUJET =====
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'help' => 'Objet de votre message',
                'attr' => [
                    'placeholder' => 'Ex: Demande de renseignements sur un bien',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Le sujet est obligatoire'
                    ]),
                    new Assert\Length([
                        'min' => 5,
                        'max' => 200,
                        'minMessage' => 'Le sujet doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le sujet ne peut pas dépasser {{ limit }} caractères'
                    ])
                ]
            ])
            
            // ===== MESSAGE =====
            ->add('message', TextareaType::class, [
                'label' => 'Votre message',
                'help' => 'Détaillez votre demande ou question',
                'attr' => [
                    'placeholder' => 'Rédigez votre message ici...',
                    'rows' => 6,
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Le message est obligatoire'
                    ]),
                    new Assert\Length([
                        'min' => 10,
                        'max' => 2000,
                        'minMessage' => 'Le message doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le message ne peut pas dépasser {{ limit }} caractères'
                    ])
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Pas de classe d'entité car c'est un formulaire simple
            'data_class' => null,
            // Validation des données côté serveur
            'validation_groups' => ['Default'],
        ]);
    }
}
