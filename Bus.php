<?php

namespace App\Entity;

use App\Repository\BusRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BusRepository::class)]
class Bus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 255)]
    private ?string $typeBus = null;

    #[ORM\Column]
    private ?int $capcite = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\ManyToOne(inversedBy: 'buses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Antenne $antenne = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $modele = null;

    #[ORM\Column]
    private array $planJson = [];

    #[ORM\Column]
    private ?bool $presenceCouloir = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $libelle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, HistoriqueStatutBus>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueStatutBus::class, mappedBy: 'bus', orphanRemoval: true)]
    private Collection $historiqueStatutBus;

    /**
     * @var Collection<int, Siege>
     */
    #[ORM\OneToMany(targetEntity: Siege::class, mappedBy: 'bus', orphanRemoval: true)]
    private Collection $sieges;

    /**
     * @var Collection<int, Voyage>
     */
    #[ORM\OneToMany(targetEntity: Voyage::class, mappedBy: 'bus')]
    private Collection $voyages;

    public function __construct()
    {
        $this->historiqueStatutBus = new ArrayCollection();
        $this->sieges = new ArrayCollection();
        $this->voyages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = $immatriculation;

        return $this;
    }

    public function getTypeBus(): ?string
    {
        return $this->typeBus;
    }

    public function setTypeBus(string $typeBus): static
    {
        $this->typeBus = $typeBus;

        return $this;
    }

    public function getCapcite(): ?int
    {
        return $this->capcite;
    }

    public function setCapcite(int $capcite): static
    {
        $this->capcite = $capcite;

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

    public function getAntenne(): ?Antenne
    {
        return $this->antenne;
    }

    public function setAntenne(?Antenne $antenne): static
    {
        $this->antenne = $antenne;

        return $this;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(?string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getPlanJson(): array
    {
        return $this->planJson;
    }

    public function setPlanJson(array $planJson): static
    {
        $this->planJson = $planJson;

        return $this;
    }

    public function isPresenceCouloir(): ?bool
    {
        return $this->presenceCouloir;
    }

    public function setPresenceCouloir(bool $presenceCouloir): static
    {
        $this->presenceCouloir = $presenceCouloir;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): static
    {
        $this->libelle = $libelle;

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

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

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
     * @return Collection<int, HistoriqueStatutBus>
     */
    public function getHistoriqueStatutBus(): Collection
    {
        return $this->historiqueStatutBus;
    }

    public function addHistoriqueStatutBu(HistoriqueStatutBus $historiqueStatutBu): static
    {
        if (!$this->historiqueStatutBus->contains($historiqueStatutBu)) {
            $this->historiqueStatutBus->add($historiqueStatutBu);
            $historiqueStatutBu->setBus($this);
        }

        return $this;
    }

    public function removeHistoriqueStatutBu(HistoriqueStatutBus $historiqueStatutBu): static
    {
        if ($this->historiqueStatutBus->removeElement($historiqueStatutBu)) {
            // set the owning side to null (unless already changed)
            if ($historiqueStatutBu->getBus() === $this) {
                $historiqueStatutBu->setBus(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Siege>
     */
    public function getSieges(): Collection
    {
        return $this->sieges;
    }

    public function addSiege(Siege $siege): static
    {
        if (!$this->sieges->contains($siege)) {
            $this->sieges->add($siege);
            $siege->setBus($this);
        }

        return $this;
    }

    public function removeSiege(Siege $siege): static
    {
        if ($this->sieges->removeElement($siege)) {
            // set the owning side to null (unless already changed)
            if ($siege->getBus() === $this) {
                $siege->setBus(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Voyage>
     */
    public function getVoyages(): Collection
    {
        return $this->voyages;
    }

    public function addVoyage(Voyage $voyage): static
    {
        if (!$this->voyages->contains($voyage)) {
            $this->voyages->add($voyage);
            $voyage->setBus($this);
        }

        return $this;
    }

    public function removeVoyage(Voyage $voyage): static
    {
        if ($this->voyages->removeElement($voyage)) {
            // set the owning side to null (unless already changed)
            if ($voyage->getBus() === $this) {
                $voyage->setBus(null);
            }
        }

        return $this;
    }
}
