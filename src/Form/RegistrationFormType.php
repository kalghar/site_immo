<?php

/**
 * Formulaire d'inscription des utilisateurs
 * 
 * Ce formulaire gère l'inscription d'un nouvel utilisateur dans l'application.
 * Il utilise le composant Form de Symfony pour :
 * - Valider les données saisies
 * - Gérer les erreurs de validation
 * - Sécuriser les entrées utilisateur
 * - Rendre l'interface utilisateur
 * 
 * @package App\Form
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Form;

// Import des classes nécessaires
use App\Entity\User;                                    // L'entité User à laquelle le formulaire est lié
use Symfony\Component\Form\AbstractType;                // Classe de base pour tous les formulaires
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;  // Type de champ checkbox
use Symfony\Component\Form\Extension\Core\Type\EmailType;     // Type de champ email
use Symfony\Component\Form\Extension\Core\Type\PasswordType;  // Type de champ mot de passe
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;  // Type de champ répété (confirmation)
use Symfony\Component\Form\Extension\Core\Type\TextType;      // Type de champ texte
use Symfony\Component\Form\FormBuilderInterface;              // Interface pour construire le formulaire
use Symfony\Component\OptionsResolver\OptionsResolver;        // Interface pour configurer les options
use Symfony\Component\Validator\Constraints\IsTrue;           // Contrainte de validation "doit être vrai"
use Symfony\Component\Validator\Constraints\Length;           // Contrainte de validation de longueur
use Symfony\Component\Validator\Constraints\NotBlank;         // Contrainte de validation "ne doit pas être vide"
use Symfony\Component\Validator\Constraints\Regex;            // Contrainte de validation regex
use Symfony\Component\Validator\Constraints\Email;            // Contrainte de validation email
use Symfony\Component\Validator\Constraints\UniqueEntity;     // Contrainte de validation unicité
use Symfony\Component\Validator\Constraints\Callback;         // Contrainte de validation personnalisée
use Symfony\Component\Validator\Context\ExecutionContextInterface;  // Interface pour le contexte de validation

/**
 * Class RegistrationFormType
 * 
 * Formulaire d'inscription qui permet aux utilisateurs de créer un compte.
 * Chaque champ est configuré avec des contraintes de validation appropriées
 * et des messages d'erreur en français.
 */
class RegistrationFormType extends AbstractType
{
    /**
     * Construction du formulaire d'inscription
     * 
     * Cette méthode définit tous les champs du formulaire avec leurs types,
     * leurs contraintes de validation et leurs options d'affichage.
     * 
     * @param FormBuilderInterface $builder L'interface pour construire le formulaire
     * @param array $options Les options du formulaire
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ===== CHAMP PRÉNOM =====
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'label_attr' => [
                    'class' => 'form-label fw-bold'  // Classes Bootstrap pour le style
                ],
                'attr' => [
                    'class' => 'form-control',       // Classe Bootstrap pour l'input
                    'placeholder' => 'Entrez votre prénom',
                    'autocomplete' => 'given-name'    // Autocomplétion navigateur
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le prénom est obligatoire'
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'Le prénom doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le prénom ne peut pas dépasser {{ limit }} caractères'
                    ]),
                    new Regex([
                        'pattern' => '/^[a-zA-ZÀ-ÿ\s\'-]+$/',
                        'message' => 'Le prénom ne peut contenir que des lettres, espaces, tirets et apostrophes'
                    ])
                ],
                'help' => 'Votre prénom (lettres, espaces, tirets et apostrophes autorisés)',
                'help_attr' => [
                    'class' => 'form-text text-muted'  // Style Bootstrap pour l'aide
                ]
            ])

            // ===== CHAMP NOM DE FAMILLE =====
            ->add('lastName', TextType::class, [
                'label' => 'Nom de famille',
                'label_attr' => [
                    'class' => 'form-label fw-bold'
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre nom de famille',
                    'autocomplete' => 'family-name'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le nom de famille est obligatoire'
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'Le nom de famille doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le nom de famille ne peut pas dépasser {{ limit }} caractères'
                    ]),
                    new Regex([
                        'pattern' => '/^[a-zA-ZÀ-ÿ\s\'-]+$/',
                        'message' => 'Le nom de famille ne peut contenir que des lettres, espaces, tirets et apostrophes'
                    ])
                ],
                'help' => 'Votre nom de famille (lettres, espaces, tirets et apostrophes autorisés)',
                'help_attr' => [
                    'class' => 'form-text text-muted'
                ]
            ])

            // ===== CHAMP EMAIL =====
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
                'label_attr' => [
                    'class' => 'form-label fw-bold'
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@email.com',
                    'autocomplete' => 'email'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'L\'adresse email est obligatoire'
                    ]),
                    new Email([
                        'message' => 'L\'adresse email \'{{ value }}\' n\'est pas valide'
                    ]),
                    new Length([
                        'max' => 180,
                        'maxMessage' => 'L\'email ne peut pas dépasser {{ limit }} caractères'
                    ])
                ],
                'help' => 'Votre adresse email sera utilisée pour vous connecter',
                'help_attr' => [
                    'class' => 'form-text text-muted'
                ]
            ])

            // ===== CHAMP MOT DE PASSE =====
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,  // Ce champ n'est pas mappé à l'entité
                'first_options' => [
                    'label' => 'Mot de passe',
                    'label_attr' => [
                        'class' => 'form-label fw-bold'
                    ],
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Choisissez un mot de passe sécurisé',
                        'autocomplete' => 'new-password'
                    ],
                    'constraints' => [
                        new NotBlank([
                            'message' => 'Le mot de passe est obligatoire'
                        ]),
                        new Length([
                            'min' => 8,
                            'max' => 4096,
                            'minMessage' => 'Le mot de passe doit contenir au moins {{ limit }} caractères',
                            'maxMessage' => 'Le mot de passe ne peut pas dépasser {{ limit }} caractères'
                        ]),
                        new Regex([
                            'pattern' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
                            'message' => 'Le mot de passe doit contenir au moins une minuscule, une majuscule, un chiffre et un caractère spécial (@$!%*?&)'
                        ])
                    ],
                    'help' => 'Minimum 8 caractères avec majuscule, minuscule, chiffre et caractère spécial',
                    'help_attr' => [
                        'class' => 'form-text text-muted'
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'label_attr' => [
                        'class' => 'form-label fw-bold'
                    ],
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Répétez votre mot de passe',
                        'autocomplete' => 'new-password'
                    ],
                    'help' => 'Répétez le même mot de passe pour confirmer',
                    'help_attr' => [
                        'class' => 'form-text text-muted'
                    ]
                ],
                'invalid_message' => 'Les mots de passe doivent être identiques',
                'constraints' => [
                    new NotBlank([
                        'message' => 'La confirmation du mot de passe est obligatoire'
                    ])
                ]
            ])

            // ===== CHAMP ACCEPTATION DES CONDITIONS =====
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'J\'accepte les conditions d\'utilisation et la politique de confidentialité',
                'label_attr' => [
                    'class' => 'form-check-label'  // Classe Bootstrap pour les checkboxes
                ],
                'attr' => [
                    'class' => 'form-check-input'  // Classe Bootstrap pour l'input
                ],
                'mapped' => false,  // Ce champ n'est pas mappé à l'entité
                'constraints' => [
                    new IsTrue([
                        'message' => 'Vous devez accepter les conditions d\'utilisation pour continuer'
                    ])
                ],
                'help' => 'Vous devez accepter les conditions pour créer votre compte',
                'help_attr' => [
                    'class' => 'form-text text-muted'
                ]
            ])
        ;
    }

    /**
     * Configuration des options du formulaire
     * 
     * Cette méthode définit les options par défaut du formulaire,
     * notamment l'entité à laquelle il est lié et les options de validation.
     * 
     * @param OptionsResolver $resolver Le résolveur d'options
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,  // L'entité liée au formulaire
            'attr' => [
                'class' => 'needs-validation',  // Classe Bootstrap pour la validation
                'novalidate' => true            // Désactive la validation HTML5 pour utiliser Symfony
            ]
        ]);
    }

    /**
     * Nom du formulaire (optionnel)
     * 
     * Cette méthode permet de définir un nom personnalisé pour le formulaire.
     * Utile pour l'identification dans les templates et la gestion des erreurs.
     * 
     * @return string Le nom du formulaire
     */
    public function getBlockPrefix(): string
    {
        return 'app_registration';  // Préfixe pour éviter les conflits de noms
    }
}

/**
 * NOTES IMPORTANTES SUR CE FORMULAIRE :
 * 
 * 1. SÉCURITÉ :
 *    - Validation côté serveur avec contraintes Symfony
 *    - Protection CSRF automatique
 *    - Validation des types de données
 *    - Messages d'erreur sécurisés
 * 
 * 2. UX/UI :
 *    - Labels clairs et descriptifs
 *    - Placeholders informatifs
 *    - Messages d'aide contextuels
 *    - Classes Bootstrap pour le style
 *    - Autocomplétion navigateur
 * 
 * 3. VALIDATION :
 *    - Contraintes sur tous les champs obligatoires
 *    - Validation de format (email, regex)
 *    - Validation de longueur appropriée
 *    - Confirmation du mot de passe
 *    - Acceptation des conditions obligatoire
 * 
 * 4. ACCESSIBILITÉ :
 *    - Labels associés aux champs
 *    - Messages d'erreur clairs
 *    - Structure sémantique correcte
 *    - Support des lecteurs d'écran
 * 
 * 5. MAINTENANCE :
 *    - Code entièrement documenté
 *    - Structure modulaire et extensible
 *    - Messages d'erreur centralisés
 *    - Configuration flexible
 */
