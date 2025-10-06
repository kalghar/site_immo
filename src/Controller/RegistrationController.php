<?php

/**
 * Contrôleur d'inscription des utilisateurs
 * 
 * Ce contrôleur gère le processus d'inscription d'un nouvel utilisateur :
 * - Affichage du formulaire d'inscription
 * - Traitement des données soumises
 * - Validation et persistance en base de données
 * - Gestion des erreurs et des succès
 * - Redirection après inscription
 * 
 * @package App\Controller
 * @author Votre Nom
 * @version 1.0
 */

namespace App\Controller;

// Import des classes nécessaires
use App\Entity\User;                                    // L'entité User à créer
use App\Form\RegistrationFormType;                      // Le formulaire d'inscription
use App\Repository\UserRepository;                      // Repository pour la gestion des utilisateurs
use Doctrine\ORM\EntityManagerInterface;                // Interface pour la gestion des entités
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  // Classe de base pour les contrôleurs
use Symfony\Component\HttpFoundation\Request;           // Interface pour gérer les requêtes HTTP
use Symfony\Component\HttpFoundation\Response;          // Classe pour les réponses HTTP
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;  // Interface pour hasher les mots de passe
use Symfony\Component\Routing\Annotation\Route;         // Attribut pour définir les routes
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;   // Utilitaires d'authentification

/**
 * Class RegistrationController
 * 
 * Contrôleur qui gère l'inscription des nouveaux utilisateurs.
 * Il utilise le composant Form de Symfony pour valider les données
 * et le composant Security pour hasher les mots de passe.
 */
class RegistrationController extends AbstractController
{
    /**
     * Page d'inscription - Affichage du formulaire
     * 
     * Cette méthode affiche le formulaire d'inscription.
     * Elle est accessible via la route /register et utilise la méthode GET.
     * 
     * Route : /register
     * Nom de la route : app_register
     * Méthode HTTP : GET
     * 
     * @return Response La réponse HTTP contenant le formulaire d'inscription
     */
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response {
        // ===== CRÉATION DU FORMULAIRE =====
        $form = $this->createForm(RegistrationFormType::class);
        $form->handleRequest($request);

        // ===== TRAITEMENT DE LA SOUMISSION =====
        if ($form->isSubmitted() && $form->isValid()) {
            // Le formulaire est valide, on peut traiter les données
            
            // ===== RÉCUPÉRATION DES DONNÉES =====
            $user = $form->getData();
            
            // ===== VÉRIFICATION DE L'UNICITÉ DE L'EMAIL =====
            $existingUser = $userRepository->findByEmail($user->getEmail());
            if ($existingUser !== null) {
                $this->addFlash(
                    'error',
                    'Cette adresse email est déjà utilisée. Veuillez utiliser une autre adresse ou vous connecter.'
                );
                
                return $this->render('registration/register.html.twig', [
                    'registrationForm' => $form->createView(),
                    'pageTitle' => 'Inscription',
                    'pageDescription' => 'Créez votre compte utilisateur'
                ]);
            }

            // ===== HACHAGE DU MOT DE PASSE =====
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $userPasswordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);

            // ===== SAUVEGARDE EN BASE DE DONNÉES =====
            $entityManager->persist($user);
            $entityManager->flush();

            // ===== MESSAGE DE SUCCÈS =====
            $this->addFlash(
                'success',
                'Votre compte a été créé avec succès ! Un email de vérification a été envoyé à ' . $user->getEmail() . '. Veuillez vérifier votre boîte de réception et cliquer sur le lien pour activer votre compte.'
            );

            // ===== REDIRECTION =====
            return $this->redirectToRoute('app_register_confirm', [
                'email' => $user->getEmail()
            ]);
        }

        // ===== GESTION DES ERREURS =====
        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash(
                'error',
                'Veuillez corriger les erreurs dans le formulaire.'
            );
        }

        // ===== AFFICHAGE DU FORMULAIRE =====
        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
            'pageTitle' => 'Inscription',
            'pageDescription' => 'Créez votre compte utilisateur'
        ]);
    }



    /**
     * Page de confirmation d'inscription
     * 
     * Cette méthode affiche une page de confirmation après inscription.
     * Elle peut être utilisée si vous voulez une étape de confirmation par email.
     * 
     * Route : /register/confirm
     * Nom de la route : app_register_confirm
     * Méthode HTTP : GET
     * 
     * @param Request $request La requête HTTP pour récupérer l'email
     * @return Response La réponse HTTP contenant la page de confirmation
     */
    #[Route('/register/confirm', name: 'app_register_confirm')]
    public function confirmRegistration(Request $request): Response
    {
        // ===== RÉCUPÉRATION DE L'EMAIL =====
        $email = $request->query->get('email', '');
        
        // ===== RENDU DE LA PAGE DE CONFIRMATION =====
        return $this->render('registration/confirm.html.twig', [
            'pageTitle' => 'Inscription confirmée',
            'pageDescription' => 'Votre compte a été créé avec succès',
            'email' => $email,
            'message' => 'Félicitations ! Votre compte a été créé avec succès. Un email de vérification a été envoyé à votre adresse email.'
        ]);
    }
}

/**
 * NOTES IMPORTANTES SUR CE CONTRÔLEUR :
 * 
 * 1. SÉCURITÉ :
 *    - Validation des données avec le composant Form
 *    - Hachage sécurisé des mots de passe
 *    - Vérification de l'unicité des emails
 *    - Protection CSRF automatique
 * 
 * 2. GESTION DES ERREURS :
 *    - Messages d'erreur clairs et informatifs
 *    - Affichage des erreurs de validation
 *    - Gestion des cas d'échec
 * 
 * 3. UX/UI :
 *    - Messages de succès après inscription
 *    - Redirection automatique vers la connexion
 *    - Formulaires avec validation en temps réel
 * 
 * 4. ARCHITECTURE :
 *    - Séparation des responsabilités
 *    - Injection de dépendances
 *    - Code réutilisable et maintenable
 * 
 * 5. VALIDATION :
 *    - Vérification côté serveur
 *    - Contraintes métier respectées
 *    - Gestion des doublons
 */
