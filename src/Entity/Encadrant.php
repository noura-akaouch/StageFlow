<?php

namespace App\Entity;

use App\Repository\EncadrantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EncadrantRepository::class)]
class Encadrant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $departement = null;

    #[ORM\OneToOne(inversedBy: 'encadrant', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, Projet>
     */
    #[ORM\OneToMany(targetEntity: Projet::class, mappedBy: 'encadrant')]
    private Collection $projets;

    /**
     * @var Collection<int, Soutenance>
     */
    #[ORM\OneToMany(targetEntity: Soutenance::class, mappedBy: 'president')]
    private Collection $presidences;

    /**
     * @var Collection<int, Soutenance>
     */
    #[ORM\ManyToMany(targetEntity: Soutenance::class, mappedBy: 'jury')]
    private Collection $soutenancesJury;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
        $this->presidences = new ArrayCollection();
        $this->soutenancesJury = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(string $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, Projet>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setEncadrant($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            // set the owning side to null (unless already changed)
            if ($projet->getEncadrant() === $this) {
                $projet->setEncadrant(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Soutenance>
     */
    public function getPresidences(): Collection
    {
        return $this->presidences;
    }

    public function addPresidence(Soutenance $presidence): static
    {
        if (!$this->presidences->contains($presidence)) {
            $this->presidences->add($presidence);
            $presidence->setPresident($this);
        }

        return $this;
    }

    public function removePresidence(Soutenance $presidence): static
    {
        if ($this->presidences->removeElement($presidence)) {
            // set the owning side to null (unless already changed)
            if ($presidence->getPresident() === $this) {
                $presidence->setPresident(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Soutenance>
     */
    public function getSoutenancesJury(): Collection
    {
        return $this->soutenancesJury;
    }

    public function addSoutenancesJury(Soutenance $soutenancesJury): static
    {
        if (!$this->soutenancesJury->contains($soutenancesJury)) {
            $this->soutenancesJury->add($soutenancesJury);
            $soutenancesJury->addJury($this);
        }

        return $this;
    }

    public function removeSoutenancesJury(Soutenance $soutenancesJury): static
    {
        if ($this->soutenancesJury->removeElement($soutenancesJury)) {
            $soutenancesJury->removeJury($this);
        }

        return $this;
    }
}
