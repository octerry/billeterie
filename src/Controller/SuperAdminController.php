<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** Pages réservées au ROLE_SUPER_ADMIN, qui hérite aussi des droits du ROLE_ADMIN*/
#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
final class SuperAdminController extends AbstractController
{
    /** fonction complets pour les événements complets*/
    #[Route('/evenements-complets', name: 'super_admin_complets')]
    public function complets(EvenementRepository $repository): Response
    {
        return $this->render('super_admin/complets.html.twig', [
            'evenements' => $repository->findComplets(),
        ]);
    }

    /** Utilisateurs inscrits aujourd'hui dans l'ordre décroissant*/
    #[Route('/inscrits-aujourdhui', name: 'super_admin_inscrits')]
    public function inscritsAujourdhui(UtilisateurRepository $repository): Response
    {
        return $this->render('super_admin/inscrits.html.twig', [
            'utilisateurs' => $repository->findInscritsAujourdhui(),
        ]);
    }

    /** Réservations d'un événement, avec le nom de l'utilisateur et le nombre de places */
    #[Route('/evenement/{id}/reservations', name: 'super_admin_reservations', requirements: ['id' => '\d+'])]
    public function reservations(Evenement $evenement): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
        ]);
    }
}
