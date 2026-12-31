<?php

namespace App\Entity;

use App\Repository\SoutenanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SoutenanceRepository::class)]
class Soutenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column]
    private ?\DateTime $dateFin = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    #[ORM\OneToOne(inversedBy: 'soutenance', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    #[ORM\ManyToOne(inversedBy: 'soutenances')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Salle $salle = null;

    #[ORM\ManyToOne(inversedBy: 'presidences')]
    private ?Encadrant $president = null;

    /**
     * @var Collection<int, Encadrant>
     */
    #[ORM\ManyToMany(targetEntity: Encadrant::class, inversedBy: 'soutenancesJury')]
    private Collection $jury;

    public function __construct()
    {
        $this->jury = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }

    public function getSalle(): ?Salle
    {
        return $this->salle;
    }

    public function setSalle(?Salle $salle): static
    {
        $this->salle = $salle;

        return $this;
    }

    public function getPresident(): ?Encadrant
    {
        return $this->president;
    }

    public function setPresident(?Encadrant $president): static
    {
        $this->president = $president;

        return $this;
    }

    /**
     * @return Collection<int, Encadrant>
     */
    public function getJury(): Collection
    {
        return $this->jury;
    }

    public function addJury(Encadrant $jury): static
    {
        if (!$this->jury->contains($jury)) {
            $this->jury->add($jury);
        }

        return $this;
    }

    public function removeJury(Encadrant $jury): static
    {
        $this->jury->removeElement($jury);

        return $this;
    }
}
