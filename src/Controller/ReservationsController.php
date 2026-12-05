<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/** Réservations de l'internaute connecté */
#[Route('/mes-reservations')]
#[IsGranted('ROLE_USER')]
final class ReservationsController extends AbstractController
{
    /** Liste des réservations de l'utilisateur connecté, les plus récentes en premier */
    #[Route('', name: 'app_mes_reservations')]
    public function index(ReservationRepository $repository): Response
    {
        return $this->render('reservations/index.html.twig', [
            'reservations' => $repository->findBy(['utilisateur' => $this->getUser()], ['dateReservation' => 'DESC']),
            // Sert à masquer le bouton d'annulation pour les événements passés
            'now' => new \DateTime(),
        ]);
    }

    /** Annulation d'une réservation (protégée par jeton CSRF) : l'état passe à false */
    #[Route('/{id}/annuler', name: 'app_reservation_cancel', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function cancel(Reservation $reservation, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // On ne peut annuler que ses propres réservations
        if ($reservation->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid('cancel' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalid'));
        } elseif (!$reservation->isEtat() || $reservation->getEvenement()->isPasse()) {
            $this->addFlash('danger', $translator->trans('flash.reservation.cancel_impossible'));
        } else {
            $reservation->setEtat(false);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.reservation.cancelled'));
        }

        return $this->redirectToRoute('app_mes_reservations');
    }
}
