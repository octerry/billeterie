<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**Réservation de places pour un événement par un utilisateur*/
#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /*L'utilisateur réserve*/
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    /*Événement réservé */
    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Evenement $evenement = null;

    /*Nombre de places réservées (spectacle flopesque ou pas flopesque, tel est la question)*/
    #[ORM\Column]
    #[Assert\NotNull(message: 'reservation.nb_places.not_null')]
    #[Assert\Positive(message: 'reservation.nb_places.positive')]
    private ?int $nbPlaces = null;

    /*Date de réservation, remplie automatiquement */
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateReservation = null;

    /** État : true = active (par défaut), false = annulée */
    #[ORM\Column(options: ['default' => true])]
    private bool $etat = true;

    public function __construct()
    {
        // Date de réservation stockée automatiquement, réservation active par défaut
        $this->dateReservation = new \DateTime();
        $this->etat = true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getEvenement(): ?Evenement
    {
        return $this->evenement;
    }

    public function setEvenement(?Evenement $evenement): static
    {
        $this->evenement = $evenement;

        return $this;
    }

    public function getNbPlaces(): ?int
    {
        return $this->nbPlaces;
    }

    public function setNbPlaces(?int $nbPlaces): static
    {
        $this->nbPlaces = $nbPlaces;

        return $this;
    }

    public function getDateReservation(): ?\DateTime
    {
        return $this->dateReservation;
    }

    public function setDateReservation(\DateTime $dateReservation): static
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }

    public function isEtat(): bool
    {
        return $this->etat;
    }

    public function setEtat(bool $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    /*Montant de la réservation : nombre de places × prix de l'événement */
    public function getMontant(): float
    {
        return (float) $this->nbPlaces * (float) $this->evenement?->getPrix();
    }
}
