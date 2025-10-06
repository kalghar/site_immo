<?php

/**
 * Contrôleur pour l'espace propriétaire (tableau de bord)
 * 
 * Selon l'énoncé du TP :
 * "Espace propriétaire (authentifié) :
 * - Tableau de bord listant les annonces de l'utilisateur avec actions 'Modifier', 'Supprimer', 'Changer le statut'
 * - Formulaire de création d'annonce (tous les champs nécessaires, validations) et formulaire d'édition"
 */

namespace App\Controller;

use App\Entity\Listing;
use App\Entity\User;
use App\Repository\ListingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour l'espace propriétaire
 * 
 * Gère le tableau de bord des utilisateurs connectés
 * Permet de voir, modifier et gérer leurs annonces
 */
#[Route('/dashboard')]
#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    /**
     * Tableau de bord principal - Liste des annonces de l'utilisateur
     * 
     * Affiche toutes les annonces de l'utilisateur connecté
     * avec des actions pour modifier, supprimer et changer le statut
     */
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function index(ListingRepository $listingRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        // Récupère toutes les annonces de l'utilisateur connecté
        $listings = $listingRepository->findByUser($user);
        
        return $this->render('dashboard/index.html.twig', [
            'listings' => $listings,
            'user' => $user,
        ]);
    }

    /**
     * Changement du statut d'une annonce
     * 
     * Permet de passer une annonce de "Brouillon" à "Publié" et vice versa
     * Selon l'énoncé : "Changer le statut"
     */
    #[Route('/listing/{id}/toggle-status', name: 'app_dashboard_toggle_status', methods: ['POST'])]
    public function toggleStatus(
        Listing $listing, 
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        // Vérifie que l'utilisateur est bien le propriétaire de l'annonce
        if ($listing->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à modifier cette annonce');
        }

        // Change le statut
        $newStatus = $listing->getStatus() === 'published' ? 'draft' : 'published';
        $listing->setStatus($newStatus);
        
        $entityManager->flush();
        
        $this->addFlash(
            'success',
            sprintf('Le statut de l\'annonce "%s" a été changé en "%s"', 
                $listing->getTitle(), 
                $newStatus === 'published' ? 'publié' : 'brouillon'
            )
        );

        return $this->redirectToRoute('app_dashboard');
    }

    /**
     * Suppression d'une annonce avec confirmation
     * 
     * Selon l'énoncé : "Suppression : demander une confirmation avant suppression"
     */
    #[Route('/listing/{id}/delete', name: 'app_dashboard_delete', methods: ['POST'])]
    public function delete(
        Listing $listing, 
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
        // Vérifie que l'utilisateur est bien le propriétaire de l'annonce
        if ($listing->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer cette annonce');
        }

        // Vérifie le token CSRF
        if (!$this->isCsrfTokenValid('delete' . $listing->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF invalide');
        }

        $title = $listing->getTitle();
        
        $entityManager->remove($listing);
        $entityManager->flush();
        
        $this->addFlash('success', sprintf('L\'annonce "%s" a été supprimée avec succès', $title));

        return $this->redirectToRoute('app_dashboard');
    }

    /**
     * Statistiques de l'utilisateur
     * 
     * Affiche des statistiques sur les annonces de l'utilisateur
     * Selon l'énoncé : "Statistiques simples dans l'espace propriétaire"
     */
    #[Route('/statistics', name: 'app_dashboard_statistics', methods: ['GET'])]
    public function statistics(ListingRepository $listingRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        $statistics = [
            'total_listings' => $listingRepository->countByUser($user),
            'published_listings' => $listingRepository->countByUserAndStatus($user, 'published'),
            'draft_listings' => $listingRepository->countByUserAndStatus($user, 'draft'),
            'recent_listings' => $listingRepository->findRecentByUser($user, 5),
        ];
        
        return $this->render('dashboard/statistics.html.twig', [
            'statistics' => $statistics,
            'user' => $user,
        ]);
    }
}
