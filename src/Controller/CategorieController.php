<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/** Administration des catégories (ROLE_ADMIN, et donc aussi ROLE_SUPER_ADMIN) */
#[Route('/admin/categorie')]
#[IsGranted('ROLE_ADMIN')]
class CategorieController extends AbstractController
{
    /** Liste des catégories par ordre alphabétique */
    #[Route('', name: 'admin_categorie_index')]
    public function index(CategorieRepository $repository): Response
    {
        return $this->render('admin/categorie/index.html.twig', [
            'categories' => $repository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    /** Ajout d'une catégorie */
    #[Route('/nouveau', name: 'admin_categorie_new')]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $em->persist($categorie);
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.category.created'));
                return $this->redirectToRoute('admin_categorie_index');
            }
            $this->addFlash('danger', $translator->trans('flash.form_invalid'));
        }

        return $this->render('admin/categorie/new.html.twig', ['form' => $form]);
    }

    /** Modification d'une catégorie */
    #[Route('/{id}/modifier', name: 'admin_categorie_edit', requirements: ['id' => '\d+'])]
    public function edit(Categorie $categorie, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.category.updated'));
                return $this->redirectToRoute('admin_categorie_index');
            }
            $this->addFlash('danger', $translator->trans('flash.form_invalid'));
        }

        return $this->render('admin/categorie/edit.html.twig', [
            'form' => $form,
            'categorie' => $categorie,
        ]);
    }

    /**Suppression d'une catégorie (celui du cours mais adapté ici)*/
    #[Route('/{id}/supprimer', name: 'admin_categorie_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Categorie $categorie, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if (!$this->isCsrfTokenValid('delete_categorie' . $categorie->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalid'));
        } elseif (!$categorie->getEvenements()->isEmpty()) {
            $this->addFlash('danger', $translator->trans('flash.category.not_empty'));
        } else {
            $em->remove($categorie);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.category.deleted'));
        }

        return $this->redirectToRoute('admin_categorie_index');
    }
}
