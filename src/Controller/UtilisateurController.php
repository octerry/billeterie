<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\EdittingPasswordType;
use App\Form\EdittingUserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/** Page "Mon compte" : modification du profil et du mot de passe de l'utilisateur connecté */
#[IsGranted('ROLE_USER')]
final class UtilisateurController extends AbstractController
{
    #[Route('/mon-compte', name: 'form_compte')]
    public function index(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, TranslatorInterface $translator): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        // Les deux formulaires ont un nom différent : seul celui qui a été envoyé est traité
        $edittingForm = $this->createForm(EdittingUserType::class, $utilisateur);
        $edittingForm->handleRequest($request);
        $passwordForm = $this->createForm(EdittingPasswordType::class);
        $passwordForm->handleRequest($request);

        // Profil (nom, prénom, email)
        if ($edittingForm->isSubmitted()) {
            if ($edittingForm->isValid()) {
                $entityManager->flush();
                $this->addFlash('success', $translator->trans('flash.user.edit_success'));

                // Redirection pour éviter un nouvel envoi du formulaire en rafraîchissant la page
                return $this->redirectToRoute('form_compte');
            }

            // Formulaire invalide : on annule les modifications faites en mémoire sur l'utilisateur
            // connecté (sinon un email invalide resterait dans la session et le déconnecterait)
            $entityManager->refresh($utilisateur);
            $this->addFlash('danger', $translator->trans('flash.user.edit_fail'));
        }

        // Mot de passe : haché avant d'être enregistré
        if ($passwordForm->isSubmitted()) {
            if ($passwordForm->isValid()) {
                $plainPassword = $passwordForm->get('plainPassword')->getData();
                $utilisateur->setMotDePasse($userPasswordHasher->hashPassword($utilisateur, $plainPassword));
                $entityManager->flush();
                $this->addFlash('success', $translator->trans('flash.user.edit_success'));

                return $this->redirectToRoute('form_compte');
            }
            $this->addFlash('danger', $translator->trans('flash.user.edit_fail'));
        }

        return $this->render('utilisateur/index.html.twig', [
            'edittingForm' => $edittingForm,
            'passwordForm' => $passwordForm,
        ]);
    }
}
