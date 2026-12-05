<?php

namespace App\Entity;

use App\Repository\EvenementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**Événement proposé à la réservation*/
#[ORM\Entity(repositoryClass: EvenementRepository::class)]
class Evenement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'evenement.titre.not_blank')]
    #[Assert\Length(max: 255, maxMessage: 'evenement.titre.max_length')]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    /** Date et heure de l'événement */
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: 'evenement.date.not_null')]
    private ?\DateTime $date = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'evenement.lieu.not_blank')]
    #[Assert\Length(max: 255, maxMessage: 'evenement.lieu.max_length')]
    private ?string $lieu = null;

    /** Nombre total de places de l'événement */
    #[ORM\Column]
    #[Assert\NotNull(message: 'evenement.nb_places.not_null')]
    #[Assert\Positive(message: 'evenement.nb_places.positive')]
    private ?int $nbPlaces = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'evenement.prix.not_null')]
    #[Assert\PositiveOrZero(message: 'evenement.prix.positive_or_zero')]
    private ?float $prix = null;

    /** Nom du fichier de l'affiche (le fichier est stocké dans public/uploads/affiches) */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $affiche = null;

    /** Catégorie de l'événement (un événement a une seule catégorie) */
    #[ORM\ManyToOne(inversedBy: 'evenements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'evenement.categorie.not_null')]
    private ?Categorie $categorie = null;

    /** Date de création : remplie automatiquement, n'apparaît dans aucun formulaire */
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateCreation = null;

    /** Réservations de l'événement.
     *
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'evenement', cascade: ['remove'], orphanRemoval: true)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
        // Date de création stockée automatiquement (c'est genial)
        $this->dateCreation = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(?\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(?string $lieu): static
    {
        $this->lieu = $lieu;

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

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(?float $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getAffiche(): ?string
    {
        return $this->affiche;
    }

    public function setAffiche(?string $affiche): static
    {
        $this->affiche = $affiche;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTime $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setEvenement($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // Remet l'événement à null côté réservation (sauf s'il a déjà changé du coup...)
            if ($reservation->getEvenement() === $this) {
                $reservation->setEvenement(null);
            }
        }

        return $this;
    }

    /* Nombre de places restantes MOINS les places des réservations non annulées (etat = true).*/
    public function getPlacesRestantes(): int
    {
        $placesReservees = 0;
        foreach ($this->reservations as $reservation) {
            if ($reservation->isEtat()) {
                $placesReservees += $reservation->getNbPlaces();
            }
        }

        return max(0, (int) $this->nbPlaces - $placesReservees);
    }

    /** Indique si l'événement est déjà passé */
    public function isPasse(): bool
    {
        return $this->date !== null && $this->date < new \DateTime();
    }
}
