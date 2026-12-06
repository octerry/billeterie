<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/admin/evenement')]
#[IsGranted('ROLE_ADMIN')]
class EvenementController extends AbstractController
{
    public function __construct(
        #[Autowire('%affiches_directory%')] private string $affichesDirectory
    ) {
    }

    /** Liste des événements */
    #[Route('', name: 'admin_evenement_index')]
    public function index(EvenementRepository $repository): Response
    {
        return $this->render('admin/evenement/index.html.twig', [
            'evenements' => $repository->findBy([], ['date' => 'DESC']),
        ]);
    }

    /** Ajout d'un événement */
    #[Route('/nouveau', name: 'admin_evenement_new')]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $evenement->setAffiche($this->upload($form->get('afficheFile')->getData()));
                $em->persist($evenement);
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.event.created'));
                return $this->redirectToRoute('admin_evenement_index');
            }
            $this->addFlash('danger', $translator->trans('flash.form_invalid'));
        }

        return $this->render('admin/evenement/new.html.twig', ['form' => $form]);
    }

    /** Modification d'un événement */
    #[Route('/{id}/modifier', name: 'admin_evenement_edit', requirements: ['id' => '\d+'])]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $file = $form->get('afficheFile')->getData();
                if ($file) {
                    // Supprime l'ancienne affiche puis enregistre la nouvelle
                    $ancienne = $this->affichesDirectory . '/' . $evenement->getAffiche();
                    if ($evenement->getAffiche() && file_exists($ancienne)) {
                        unlink($ancienne);
                    }
                    $evenement->setAffiche($this->upload($file));
                }
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.event.updated'));
                return $this->redirectToRoute('admin_evenement_index');
            }
            $this->addFlash('danger', $translator->trans('flash.form_invalid'));
        }

        return $this->render('admin/evenement/edit.html.twig', [
            'form' => $form,
            'evenement' => $evenement,
        ]);
    }

    /** Suppression d'un événement (l'affiche est supprimée par App\EventListener\EvenementAfficheListener) */
    #[Route('/{id}/supprimer', name: 'admin_evenement_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if ($this->isCsrfTokenValid('delete' . $evenement->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($evenement);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.event.deleted'));
        } else {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalid'));
        }

        return $this->redirectToRoute('admin_evenement_index');
    }

    /** Déplace le fichier envoyé avec un nom unique et retourne ce nom */
    private function upload(?UploadedFile $file): ?string
    {
        if (!$file) {
            return null;
        }
        $nom = uniqid('affiche_', true) . '.' . $file->guessExtension();
        $file->move($this->affichesDirectory, $nom);

        return $nom;
    }
}