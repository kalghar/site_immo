<?php

namespace App\Controller;

use App\Entity\Photo;
use App\Entity\Listing;
use App\Form\PhotoType;
use App\Repository\PhotoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour la gestion des photos des propriétés
 * Permet d'ajouter, supprimer et gérer les photos des annonces immobilières
 */
#[Route('/photo')]
class PhotoController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private PhotoRepository $photoRepository
    ) {}

    /**
     * Affiche la galerie de photos d'une propriété
     * Route publique accessible à tous les visiteurs
     */
    #[Route('/gallery/{listingId}', name: 'app_photo_gallery', methods: ['GET'])]
    public function gallery(int $listingId): Response
    {
        // Récupère l'annonce avec ses photos
        $listing = $this->entityManager->getRepository(Listing::class)->find($listingId);
        
        if (!$listing) {
            throw $this->createNotFoundException('Annonce non trouvée');
        }

        // Récupère toutes les photos de l'annonce, triées par ordre d'affichage
        $photos = $this->photoRepository->findByListingOrdered($listingId);

        return $this->render('photo/gallery.html.twig', [
            'listing' => $listing,
            'photos' => $photos
        ]);
    }

    /**
     * Ajoute une nouvelle photo à une propriété
     * Seuls les propriétaires et administrateurs peuvent ajouter des photos
     */
    #[Route('/add/{listingId}', name: 'app_photo_add', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function add(Request $request, string $listingId): Response
    {
        // Valide que l'ID est un entier valide
        if (!is_numeric($listingId) || (int)$listingId <= 0) {
            $this->addFlash('error', 'ID d\'annonce invalide');
            return $this->redirectToRoute('app_listing_index');
        }
        
        // Récupère l'annonce
        $listing = $this->entityManager->getRepository(Listing::class)->find((int)$listingId);
        
        if (!$listing) {
            throw $this->createNotFoundException('Annonce non trouvée');
        }

        // Vérifie que l'utilisateur est propriétaire ou administrateur
        if ($listing->getOwner() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à modifier cette annonce');
        }

        // Crée le formulaire d'ajout de photo
        $photo = new Photo();
        $photo->setListing($listing);
        
        // Détermine l'ordre d'affichage (après la dernière photo existante)
        $lastPhoto = $this->photoRepository->findLastPhotoByListing($listingId);
        $photo->setDisplayOrder($lastPhoto ? $lastPhoto->getDisplayOrder() + 1 : 1);
        
        // Définit un nom temporaire pour éviter l'erreur de validation
        $photo->setName('temp_' . uniqid());

        $form = $this->createForm(PhotoType::class, $photo);
        $form->handleRequest($request);



        if ($form->isSubmitted() && $form->isValid()) {
            // Gère l'upload du fichier
            $uploadedFile = $form->get('file')->getData();
            
            if ($uploadedFile) {
                // Génère un nom de fichier unique
                $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();
                
                // Déplace le fichier vers le dossier d'upload
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/photos/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $uploadedFile->move($uploadDir, $newFilename);
                
                // Enregistre le nom du fichier dans l'entité
                $photo->setName($newFilename);
                
                // Si c'est la première photo, la marque comme photo principale
                if (empty($this->photoRepository->findByListing($listingId))) {
                    $photo->setIsMain(true);
                }
            }

            // Sauvegarde la photo en base de données
            $this->entityManager->persist($photo);
            $this->entityManager->flush();

            $this->addFlash('success', 'Photo ajoutée avec succès !');
            
            return $this->redirectToRoute('app_listing_show', ['id' => $listingId]);
        }

        return $this->render('photo/add.html.twig', [
            'form' => $form,
            'listing' => $listing
        ]);
    }

    /**
     * Supprime une photo
     * Seuls les propriétaires et administrateurs peuvent supprimer des photos
     */
    #[Route('/delete/{id}', name: 'app_photo_delete', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function delete(Request $request, Photo $photo): Response
    {
        $listing = $photo->getListing();
        
        // Vérifie que l'utilisateur est propriétaire ou administrateur
        if ($listing->getOwner() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer cette photo');
        }

        // Vérifie le token CSRF
        if ($this->isCsrfTokenValid('delete' . $photo->getId(), $request->request->get('_token'))) {
            // Supprime le fichier physique
            $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/photos/' . $photo->getName();
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Si c'était la photo principale, marque la première photo restante comme principale
            if ($photo->getIsMain()) {
                $remainingPhotos = $this->photoRepository->findByListing($listing->getId());
                if (!empty($remainingPhotos)) {
                    $remainingPhotos[0]->setIsMain(true);
                    $this->entityManager->persist($remainingPhotos[0]);
                }
            }

            // Supprime la photo de la base de données
            $this->entityManager->remove($photo);
            $this->entityManager->flush();

            $this->addFlash('success', 'Photo supprimée avec succès !');
        }

        return $this->redirectToRoute('app_listing_show', ['id' => $listing->getId()]);
    }

    /**
     * Définit une photo comme photo principale
     * Seuls les propriétaires et administrateurs peuvent modifier les photos principales
     */
    #[Route('/set-main/{id}', name: 'app_photo_set_main', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function setMain(Request $request, Photo $photo): Response
    {
        $listing = $photo->getListing();
        
        // Vérifie que l'utilisateur est propriétaire ou administrateur
        if ($listing->getOwner() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à modifier cette annonce');
        }

        // Vérifie le token CSRF
        if ($this->isCsrfTokenValid('set-main' . $photo->getId(), $request->request->get('_token'))) {
            // Retire le statut de photo principale de toutes les photos de cette annonce
            $allPhotos = $this->photoRepository->findByListing($listing->getId());
            foreach ($allPhotos as $existingPhoto) {
                $existingPhoto->setIsMain(false);
                $this->entityManager->persist($existingPhoto);
            }

            // Définit la nouvelle photo principale
            $photo->setIsMain(true);
            $this->entityManager->persist($photo);
            $this->entityManager->flush();

            $this->addFlash('success', 'Photo principale mise à jour !');
        }

        return $this->redirectToRoute('app_listing_show', ['id' => $listing->getId()]);
    }

    /**
     * Modifie l'ordre d'affichage des photos
     * Seuls les propriétaires et administrateurs peuvent réorganiser les photos
     */
    #[Route('/reorder/{listingId}', name: 'app_photo_reorder', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function reorder(Request $request, int $listingId): Response
    {
        // Récupère l'annonce
        $listing = $this->entityManager->getRepository(Listing::class)->find($listingId);
        
        if (!$listing) {
            throw $this->createNotFoundException('Annonce non trouvée');
        }

        // Vérifie que l'utilisateur est propriétaire ou administrateur
        if ($listing->getOwner() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à modifier cette annonce');
        }

        // Récupère l'ordre des photos depuis la requête AJAX
        $photoOrder = json_decode($request->getContent(), true);
        
        if (is_array($photoOrder)) {
            foreach ($photoOrder as $photoData) {
                if (isset($photoData['id']) && isset($photoData['order'])) {
                    $photo = $this->photoRepository->find($photoData['id']);
                    if ($photo && $photo->getListing()->getId() === $listingId) {
                        $photo->setDisplayOrder($photoData['order']);
                        $this->entityManager->persist($photo);
                    }
                }
            }
            
            $this->entityManager->flush();
            
            return new Response('OK', Response::HTTP_OK);
        }

        return new Response('Erreur', Response::HTTP_BAD_REQUEST);
    }
}
