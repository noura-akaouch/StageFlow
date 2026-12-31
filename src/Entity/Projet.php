<?php

namespace App\Entity;

use App\Repository\ProjetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20,unique: true)]
    private ?string $reference = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 10)]
    private ?string $type = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateAttribution = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateLimiteRapport = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2, nullable: true)]
    private ?string $noteSoutenance = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $remarques = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $datePublication = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    private ?Entreprise $entreprise = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    private ?Encadrant $encadrant = null;

    /**
     * @var Collection<int, MembreProjet>
     */
    #[ORM\OneToMany(targetEntity: MembreProjet::class, mappedBy: 'projet', orphanRemoval: true)]
    private Collection $membreProjets;

    /**
     * @var Collection<int, Livrable>
     */
    #[ORM\OneToMany(targetEntity: Livrable::class, mappedBy: 'projet', orphanRemoval: true)]
    private Collection $livrables;

    #[ORM\OneToOne(mappedBy: 'projet', cascade: ['persist', 'remove'])]
    private ?Soutenance $soutenance = null;

    public function __construct()
    {
        $this->membreProjets = new ArrayCollection();
        $this->livrables = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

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

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateAttribution(): ?\DateTime
    {
        return $this->dateAttribution;
    }

    public function setDateAttribution(?\DateTime $dateAttribution): static
    {
        $this->dateAttribution = $dateAttribution;

        return $this;
    }

    public function getDateLimiteRapport(): ?\DateTime
    {
        return $this->dateLimiteRapport;
    }

    public function setDateLimiteRapport(?\DateTime $dateLimiteRapport): static
    {
        $this->dateLimiteRapport = $dateLimiteRapport;

        return $this;
    }

    public function getNoteSoutenance(): ?string
    {
        return $this->noteSoutenance;
    }

    public function setNoteSoutenance(?string $noteSoutenance): static
    {
        $this->noteSoutenance = $noteSoutenance;

        return $this;
    }

    public function getRemarques(): ?string
    {
        return $this->remarques;
    }

    public function setRemarques(?string $remarques): static
    {
        $this->remarques = $remarques;

        return $this;
    }

    public function getDatePublication(): ?\DateTime
    {
        return $this->datePublication;
    }

    public function setDatePublication(?\DateTime $datePublication): static
    {
        $this->datePublication = $datePublication;

        return $this;
    }

    public function getEntreprise(): ?Entreprise
    {
        return $this->entreprise;
    }

    public function setEntreprise(?Entreprise $entreprise): static
    {
        $this->entreprise = $entreprise;

        return $this;
    }

    public function getEncadrant(): ?Encadrant
    {
        return $this->encadrant;
    }

    public function setEncadrant(?Encadrant $encadrant): static
    {
        $this->encadrant = $encadrant;

        return $this;
    }

    /**
     * @return Collection<int, MembreProjet>
     */
    public function getMembreProjets(): Collection
    {
        return $this->membreProjets;
    }

    public function addMembreProjet(MembreProjet $membreProjet): static
    {
        if (!$this->membreProjets->contains($membreProjet)) {
            $this->membreProjets->add($membreProjet);
            $membreProjet->setProjet($this);
        }

        return $this;
    }

    public function removeMembreProjet(MembreProjet $membreProjet): static
    {
        if ($this->membreProjets->removeElement($membreProjet)) {
            // set the owning side to null (unless already changed)
            if ($membreProjet->getProjet() === $this) {
                $membreProjet->setProjet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Livrable>
     */
    public function getLivrables(): Collection
    {
        return $this->livrables;
    }

    public function addLivrable(Livrable $livrable): static
    {
        if (!$this->livrables->contains($livrable)) {
            $this->livrables->add($livrable);
            $livrable->setProjet($this);
        }

        return $this;
    }

    public function removeLivrable(Livrable $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            // set the owning side to null (unless already changed)
            if ($livrable->getProjet() === $this) {
                $livrable->setProjet(null);
            }
        }

        return $this;
    }

    public function getSoutenance(): ?Soutenance
    {
        return $this->soutenance;
    }

    public function setSoutenance(Soutenance $soutenance): static
    {
        // set the owning side of the relation if necessary
        if ($soutenance->getProjet() !== $this) {
            $soutenance->setProjet($this);
        }

        $this->soutenance = $soutenance;

        return $this;
    }
}
