<?php

namespace App\Controller;

use App\Form\ContactFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur pour la page de contact
 * 
 * Selon l'énoncé du TP : "Contact : formulaire (nom, email, sujet, message) + accusé de réception à l'écran"
 * 
 * Ce contrôleur gère :
 * - L'affichage du formulaire de contact
 * - La validation et le traitement du formulaire
 * - L'affichage de l'accusé de réception
 */
final class ContactController extends AbstractController
{
    /**
     * Page de contact avec formulaire
     * 
     * Route : /contact
     * 
     * Cette méthode :
     * 1. Affiche le formulaire de contact
     * 2. Traite la soumission du formulaire
     * 3. Affiche un accusé de réception
     */
    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        // Crée le formulaire de contact
        $form = $this->createForm(ContactFormType::class);
        
        // Traite la soumission du formulaire
        $form->handleRequest($request);
        
        // Vérifie si le formulaire a été soumis et est valide
        if ($form->isSubmitted() && $form->isValid()) {
            // Récupère les données du formulaire
            $contactData = $form->getData();
            
            // Ici on pourrait envoyer un email ou sauvegarder en base
            // Pour l'instant, on affiche juste l'accusé de réception
            
            // Ajoute un message flash de succès
            $this->addFlash(
                'success',
                'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.'
            );
            
            // Redirige vers la même page pour éviter la double soumission
            return $this->redirectToRoute('app_contact');
        }
        
        // Affiche le formulaire (première visite ou après erreur de validation)
        return $this->render('contact/index.html.twig', [
            'contactForm' => $form->createView(),
            'pageTitle' => 'Contactez-nous',
            'pageDescription' => 'Formulaire de contact pour toute question ou demande de renseignements'
        ]);
    }
}
