<?php

namespace App\Controller;

use App\Form\EdittingPasswordType;
use App\Form\EdittingUserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class UtilisateurController extends AbstractController
{
    #[Route('/mon-compte', name: 'form_compte')]
    public function index(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager, TranslatorInterface $translator): Response
    {
        $utilisateur = $this->getUser();
        $edittingForm = $this->createForm(EdittingUserType::class, $utilisateur);
        $edittingForm->handleRequest($request);
        $passwordForm = $this->createForm(EdittingPasswordType::class, $utilisateur);
        $passwordForm->handleRequest($request);

        if ($edittingForm->isSubmitted() && $edittingForm->isValid()) {
            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', $translator->trans('flash.user.edit_success'));
        }
        else {
            $this->addFlash('danger', $translator->trans('flash.user.edit_fail'));
        }

        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {
            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', $translator->trans('flash.user.edit_success'));
        }
        else {
            $this->addFlash('danger', $translator->trans('flash.user.edit_fail'));
        }

        return $this->render('utilisateur/index.html.twig', [
            'edittingForm' => $edittingForm,
            'passwordForm' => $passwordForm,
        ]);
    }
}
