<?php

namespace App\Entity;

use App\Repository\AntenneRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AntenneRepository::class)]
class Antenne
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 255)]
    private ?string $pays = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $telephone = null;

    #[ORM\ManyToOne(inversedBy: 'antennes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'antenne')]
    private Collection $users;

    /**
     * @var Collection<int, Bus>
     */
    #[ORM\OneToMany(targetEntity: Bus::class, mappedBy: 'antenne')]
    private Collection $buses;

    /**
     * @var Collection<int, DocumentFinancier>
     */
    #[ORM\OneToMany(targetEntity: DocumentFinancier::class, mappedBy: 'antenne', orphanRemoval: true)]
    private Collection $documentFinanciers;

    /**
     * @var Collection<int, Caisse>
     */
    #[ORM\OneToMany(targetEntity: Caisse::class, mappedBy: 'antenne', orphanRemoval: true)]
    private Collection $caisses;

    /**
     * @var Collection<int, Operation>
     */
    #[ORM\OneToMany(targetEntity: Operation::class, mappedBy: 'antenne', orphanRemoval: true)]
    private Collection $operations;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->buses = new ArrayCollection();
        $this->documentFinanciers = new ArrayCollection();
        $this->caisses = new ArrayCollection();
        $this->operations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(string $pays): static
    {
        $this->pays = $pays;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getAgence(): ?Agence
    {
        return $this->agence;
    }

    public function setAgence(?Agence $agence): static
    {
        $this->agence = $agence;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setAntenne($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getAntenne() === $this) {
                $user->setAntenne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Bus>
     */
    public function getBuses(): Collection
    {
        return $this->buses;
    }

    public function addBus(Bus $bus): static
    {
        if (!$this->buses->contains($bus)) {
            $this->buses->add($bus);
            $bus->setAntenne($this);
        }

        return $this;
    }

    public function removeBus(Bus $bus): static
    {
        if ($this->buses->removeElement($bus)) {
            // set the owning side to null (unless already changed)
            if ($bus->getAntenne() === $this) {
                $bus->setAntenne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, DocumentFinancier>
     */
    public function getDocumentFinanciers(): Collection
    {
        return $this->documentFinanciers;
    }

    public function addDocumentFinancier(DocumentFinancier $documentFinancier): static
    {
        if (!$this->documentFinanciers->contains($documentFinancier)) {
            $this->documentFinanciers->add($documentFinancier);
            $documentFinancier->setAntenne($this);
        }

        return $this;
    }

    public function removeDocumentFinancier(DocumentFinancier $documentFinancier): static
    {
        if ($this->documentFinanciers->removeElement($documentFinancier)) {
            // set the owning side to null (unless already changed)
            if ($documentFinancier->getAntenne() === $this) {
                $documentFinancier->setAntenne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Caisse>
     */
    public function getCaisses(): Collection
    {
        return $this->caisses;
    }

    public function addCaiss(Caisse $caiss): static
    {
        if (!$this->caisses->contains($caiss)) {
            $this->caisses->add($caiss);
            $caiss->setAntenne($this);
        }

        return $this;
    }

    public function removeCaiss(Caisse $caiss): static
    {
        if ($this->caisses->removeElement($caiss)) {
            // set the owning side to null (unless already changed)
            if ($caiss->getAntenne() === $this) {
                $caiss->setAntenne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Operation>
     */
    public function getOperations(): Collection
    {
        return $this->operations;
    }

    public function addOperation(Operation $operation): static
    {
        if (!$this->operations->contains($operation)) {
            $this->operations->add($operation);
            $operation->setAntenne($this);
        }

        return $this;
    }

    public function removeOperation(Operation $operation): static
    {
        if ($this->operations->removeElement($operation)) {
            // set the owning side to null (unless already changed)
            if ($operation->getAntenne() === $this) {
                $operation->setAntenne(null);
            }
        }

        return $this;
    }
}
