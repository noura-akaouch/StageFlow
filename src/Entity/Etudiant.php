<?php

namespace App\Entity;

use App\Repository\EtudiantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtudiantRepository::class)]
class Etudiant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, unique: true)]
    private ?string $numeroApogee = null;

    #[ORM\OneToOne(inversedBy: 'etudiant', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, MembreProjet>
     */
    #[ORM\OneToMany(targetEntity: MembreProjet::class, mappedBy: 'etudiant')]
    private Collection $membreProjets;

    /**
     * @var Collection<int, Livrable>
     */
    #[ORM\OneToMany(targetEntity: Livrable::class, mappedBy: 'deposant')]
    private Collection $livrables;

    public function __construct()
    {
        $this->membreProjets = new ArrayCollection();
        $this->livrables = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroApogee(): ?string
    {
        return $this->numeroApogee;
    }

    public function setNumeroApogee(string $numeroApogee): static
    {
        $this->numeroApogee = $numeroApogee;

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
            $membreProjet->setEtudiant($this);
        }

        return $this;
    }

    public function removeMembreProjet(MembreProjet $membreProjet): static
    {
        if ($this->membreProjets->removeElement($membreProjet)) {
            // set the owning side to null (unless already changed)
            if ($membreProjet->getEtudiant() === $this) {
                $membreProjet->setEtudiant(null);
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
            $livrable->setDeposant($this);
        }

        return $this;
    }

    public function removeLivrable(Livrable $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            // set the owning side to null (unless already changed)
            if ($livrable->getDeposant() === $this) {
                $livrable->setDeposant(null);
            }
        }

        return $this;
    }
}
