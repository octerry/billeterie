<?php

namespace App\EventListener;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\DependencyInjection\Attribute\Autowire;


#[AsEntityListener(event: Events::postRemove, method: 'postRemove', entity: Evenement::class)]
class EvenementAfficheListener
{
    public function __construct(
        #[Autowire('%affiches_directory%')] private string $affichesDirectory
    ) {
    }

    public function postRemove(Evenement $evenement): void
    {
        if (!$evenement->getAffiche()) {
            return;
        }

        $chemin = $this->affichesDirectory . '/' . $evenement->getAffiche();
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
}
