<?php

namespace App\Entity;

use App\Repository\TypeVeloRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeVeloRepository::class)]
class TypeVelo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Collection<int, Velo>
     */
    #[ORM\OneToMany(targetEntity: Velo::class, mappedBy: 'typeVelo')]
    private Collection $nomType;

    public function __construct()
    {
        $this->nomType = new ArrayCollection();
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

    /**
     * @return Collection<int, Velo>
     */
    public function getNomType(): Collection
    {
        return $this->nomType;
    }

    public function addNomType(Velo $nomType): static
    {
        if (!$this->nomType->contains($nomType)) {
            $this->nomType->add($nomType);
            $nomType->setTypeVelo($this);
        }

        return $this;
    }

    public function removeNomType(Velo $nomType): static
    {
        if ($this->nomType->removeElement($nomType)) {
            // set the owning side to null (unless already changed)
            if ($nomType->getTypeVelo() === $this) {
                $nomType->setTypeVelo(null);
            }
        }

        return $this;
    }
}
