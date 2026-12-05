<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }

    /**
     * Requête personnalisée (SUPER_ADMIN) : utilisateurs inscrits aujourd'hui
     * (entre aujourd'hui 00:00 inclus et demain 00:00 exclu), du plus récent au plus ancien.
     *
     * @return Utilisateur[]
     */
    public function findInscritsAujourdhui(): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.dateInscription >= :debut')
            ->andWhere('u.dateInscription < :fin')
            ->setParameter('debut', new \DateTime('today'))
            ->setParameter('fin', new \DateTime('tomorrow'))
            ->orderBy('u.dateInscription', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Re-hache automatiquement le mot de passe si l'algorithme de hachage a évolué.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Utilisateur) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setMotDePasse($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }
}
