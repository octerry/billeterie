<?php

namespace App\Controller;

use App\Entity\Evenement;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** Pages réservées au ROLE_SUPER_ADMIN */
#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
final class SuperAdminController extends AbstractController
{
    /** Réservations d'un événement, avec le nom de l'utilisateur et le nombre de places */
    #[Route('/evenement/{id}/reservations', name: 'super_admin_reservations', requirements: ['id' => '\d+'])]
    public function reservations(Evenement $evenement): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
        ]);
    }
}
