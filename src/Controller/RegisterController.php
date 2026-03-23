<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegisterType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request; // 
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class RegisterController extends AbstractController
{
    /** 
     * @Route("/inscription", name="app_inscription")
     */
    public function index(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegisterType::class, $user);

      $form->handleRequest($request);

        // On vérifie D'ABORD si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {
            
            $user = $form->getData(); // Récupère la data du formulaire

            // --- DEBUT DU CRYPTAGE (Placé à l'intérieur du IF) ---
            $motDePasseEnClair = $user->getPassword();
            $motDePasseCrypte = $hasher->hashPassword($user, $motDePasseEnClair);
            $user->setPassword($motDePasseCrypte);
            // --- FIN DU CRYPTAGE ---

            // Ensuite, on sauvegarde en base de données
            $entityManager->persist($user);
            $entityManager->flush();
            
            // Optionnel : redirection après succès
            // return $this->redirectToRoute('app_accueil');
        }
        
        return $this->render('register/index.html.twig', [
            'form' => $form->createView()          
        ]);
    }
}