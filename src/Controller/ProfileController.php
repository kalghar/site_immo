<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\ProfileEditType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Contrôleur pour la gestion du profil utilisateur
 * Permet de consulter et modifier les informations personnelles
 */
#[Route('/profile')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ProfileController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {}
    /**
     * Affiche le profil de l'utilisateur connecté
     */
    #[Route('/', name: 'app_profile_show', methods: ['GET'])]
    public function show(): Response
    {
        $user = $this->getUser();

        return $this->render('profile/show.html.twig', [
            'user' => $user
        ]);
    }

    /**
     * Affiche le formulaire d'édition du profil
     */
    #[Route('/edit', name: 'app_profile_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request): Response
    {
        $user = $this->getUser();
        $form = $this->createForm(ProfileEditType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Vérifie si c'est une demande de suppression de compte
            $deleteAccount = $request->request->get('profile_edit')['deleteAccount'] ?? false;
            $confirmPassword = $request->request->get('profile_edit')['confirmPassword'] ?? null;
            
            if ($deleteAccount) {
                // Vérifie le mot de passe actuel
                if (!$confirmPassword || !$this->passwordHasher->isPasswordValid($user, $confirmPassword)) {
                    $this->addFlash('error', 'Mot de passe incorrect. La suppression du compte a été annulée.');
                    return $this->render('profile/edit.html.twig', [
                        'form' => $form,
                        'user' => $user
                    ]);
                }
                
                // Supprime le compte
                $this->entityManager->remove($user);
                $this->entityManager->flush();
                
                // Déconnecte l'utilisateur
                $this->container->get('security.token_storage')->setToken(null);
                $request->getSession()->invalidate();
                
                $this->addFlash('success', 'Votre compte a été supprimé avec succès. Nous sommes désolés de vous voir partir.');
                return $this->redirectToRoute('app_home');
            }
            
            // Gère le changement de mot de passe si fourni
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
            }

            // Sauvegarde les modifications
            $this->entityManager->flush();

            $this->addFlash('success', 'Votre profil a été mis à jour avec succès !');
            return $this->redirectToRoute('app_profile_show');
        }

        return $this->render('profile/edit.html.twig', [
            'form' => $form,
            'user' => $user
        ]);
    }
}
