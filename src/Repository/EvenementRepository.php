<?php

namespace App\Repository;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    /**
     * Événements à venir (date non passée), du plus proche au plus lointain,
     * filtrables par catégorie.
     *
     * @return Evenement[]
     */
    public function findUpcoming(?Categorie $categorie = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->andWhere('e.date >= :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.date', 'ASC'); //affiche les evenements dans un ordre chrono

        if ($categorie) {
            $qb->andWhere('e.categorie = :categorie')
               ->setParameter('categorie', $categorie); //filtre s'joute a la requete
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Requête personnalisée (SUPER_ADMIN) : événements complets, c'est-à-dire dont
     * la somme des places des réservations non annulées atteint le nombre de places.
     *
     * @return Evenement[]
     */
    public function findComplets(): array
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.reservations', 'r', 'WITH', 'r.etat = true')
            ->groupBy('e.id')
            ->having('e.nbPlaces <= COALESCE(SUM(r.nbPlaces), 0)')
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }
}