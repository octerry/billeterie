<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\CategorieRepository;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class AccueilController extends AbstractController
{
    /** Accueil : événements à venir, filtrables par catégorie */
    #[Route('/', name: 'app_home')]
    public function index(
        Request $request,
        EvenementRepository $evenementRepository,
        CategorieRepository $categorieRepository
    ): Response {
        $categorieId = $request->query->getInt('categorie'); //lit l'URL avec la ligne en desosus
        $categorie = $categorieId ? $categorieRepository->find($categorieId) : null;

        return $this->render('accueil/index.html.twig', [
            'evenements' => $evenementRepository->findUpcoming($categorie), //appelle la méthode des evenements chrono
            'categories' => $categorieRepository->findAll(),
            'categorieActive' => $categorie,
        ]);
    }

    /** Fiche événement + formulaire de réservation */
    #[Route('/evenement/{id}', name: 'app_evenement_show', requirements: ['id' => '\d+'])]
    public function show(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Seul un utilisateur connecté peut réserver
            $this->denyAccessUnlessGranted('ROLE_USER');

            if ($evenement->getDate() < new \DateTimeImmutable()) {
                $this->addFlash('danger', $translator->trans('flash.reservation.past_event'));
            } elseif ($reservation->getNbPlaces() > $evenement->getPlacesRestantes()) {
                $this->addFlash('danger', $translator->trans('flash.reservation.not_enough_places'));
            } else {
                // L'utilisateur connecté est attribué automatiquement
                $reservation->setUtilisateur($this->getUser());
                $reservation->setEvenement($evenement);
                $em->persist($reservation);
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.reservation.success'));
                return $this->redirectToRoute('app_mes_reservations');
            }
        }

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }
}