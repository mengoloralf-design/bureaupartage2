<?php

namespace App\Entity;

use App\Repository\VeloRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VeloRepository::class)]
class Velo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $numVelo = null;

    #[ORM\Column]
    private ?\DateTime $dateMiseEnCirculation = null;

    #[ORM\Column]
    private ?bool $enMaintenance = null;

    #[ORM\ManyToOne(inversedBy: 'nomType')]
    private ?TypeVelo $typeVelo = null;

    /**
     * @var Collection<int, ReservationVelo>
     */
    #[ORM\OneToMany(targetEntity: ReservationVelo::class, mappedBy: 'Velo')]
    private Collection $reservationVelos;

    public function __construct()
    {
        $this->reservationVelos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNumVelo(): ?string
    {
        return $this->numVelo;
    }

    public function setNumVelo(string $numVelo): static
    {
        $this->numVelo = $numVelo;

        return $this;
    }

    public function getDateMiseEnCirculation(): ?\DateTime
    {
        return $this->dateMiseEnCirculation;
    }

    public function setDateMiseEnCirculation(\DateTime $dateMiseEnCirculation): static
    {
        $this->dateMiseEnCirculation = $dateMiseEnCirculation;

        return $this;
    }

    public function isEnMaintenance(): ?bool
    {
        return $this->enMaintenance;
    }

    public function setEnMaintenance(bool $enMaintenance): static
    {
        $this->enMaintenance = $enMaintenance;

        return $this;
    }

    public function getTypeVelo(): ?TypeVelo
    {
        return $this->typeVelo;
    }

    public function setTypeVelo(?TypeVelo $typeVelo): static
    {
        $this->typeVelo = $typeVelo;

        return $this;
    }

    /**
     * @return Collection<int, ReservationVelo>
     */
    public function getReservationVelos(): Collection
    {
        return $this->reservationVelos;
    }

    public function addReservationVelo(ReservationVelo $reservationVelo): static
    {
        if (!$this->reservationVelos->contains($reservationVelo)) {
            $this->reservationVelos->add($reservationVelo);
            $reservationVelo->setVelo($this);
        }

        return $this;
    }

    public function removeReservationVelo(ReservationVelo $reservationVelo): static
    {
        if ($this->reservationVelos->removeElement($reservationVelo)) {
            // set the owning side to null (unless already changed)
            if ($reservationVelo->getVelo() === $this) {
                $reservationVelo->setVelo(null);
            }
        }

        return $this;
    }
}
