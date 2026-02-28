<?php

namespace App\Entity;

use App\Repository\LigneRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LigneRepository::class)]
class Ligne
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $villeDepart = null;

    #[ORM\Column(length: 255)]
    private ?string $paysDepart = null;

    #[ORM\Column(length: 255)]
    private ?string $villeDestination = null;

    #[ORM\Column(length: 255)]
    private ?string $paysDestination = null;

    #[ORM\Column(length: 255)]
    private ?string $dureePrevue = null;

    #[ORM\Column]
    private ?bool $isAvailable = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\ManyToOne(inversedBy: 'lignes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, HistoriqueStatutLigne>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueStatutLigne::class, mappedBy: 'ligne', orphanRemoval: true)]
    private Collection $historiqueStatutLignes;

    /**
     * @var Collection<int, Voyage>
     */
    #[ORM\OneToMany(targetEntity: Voyage::class, mappedBy: 'ligne', orphanRemoval: true)]
    private Collection $voyages;

    /**
     * @var Collection<int, TauxCommission>
     */
    #[ORM\OneToMany(targetEntity: TauxCommission::class, mappedBy: 'ligne', orphanRemoval: true)]
    private Collection $tauxCommissions;

    /**
     * @var Collection<int, Tarif>
     */
    #[ORM\OneToMany(targetEntity: Tarif::class, mappedBy: 'ligne', orphanRemoval: true)]
    private Collection $tarifs;

    #[ORM\Column(length: 255)]
    private ?string $distance_en_km = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    public function __construct()
    {
        $this->historiqueStatutLignes = new ArrayCollection();
        $this->voyages = new ArrayCollection();
        $this->tauxCommissions = new ArrayCollection();
        $this->tarifs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVilleDepart(): ?string
    {
        return $this->villeDepart;
    }

    public function setVilleDepart(string $villeDepart): static
    {
        $this->villeDepart = $villeDepart;

        return $this;
    }

    public function getPaysDepart(): ?string
    {
        return $this->paysDepart;
    }

    public function setPaysDepart(string $paysDepart): static
    {
        $this->paysDepart = $paysDepart;

        return $this;
    }

    public function getVilleDestination(): ?string
    {
        return $this->villeDestination;
    }

    public function setVilleDestination(string $villeDestination): static
    {
        $this->villeDestination = $villeDestination;

        return $this;
    }

    public function getPaysDestination(): ?string
    {
        return $this->paysDestination;
    }

    public function setPaysDestination(string $paysDestination): static
    {
        $this->paysDestination = $paysDestination;

        return $this;
    }

    public function getDureePrevue(): ?string
    {
        return $this->dureePrevue;
    }

    public function setDureePrevue(string $dureePrevue): static
    {
        $this->dureePrevue = $dureePrevue;

        return $this;
    }

    public function isAvailable(): ?bool
    {
        return $this->isAvailable;
    }

    public function setIsAvailable(bool $isAvailable): static
    {
        $this->isAvailable = $isAvailable;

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
     * @return Collection<int, HistoriqueStatutLigne>
     */
    public function getHistoriqueStatutLignes(): Collection
    {
        return $this->historiqueStatutLignes;
    }

    public function addHistoriqueStatutLigne(HistoriqueStatutLigne $historiqueStatutLigne): static
    {
        if (!$this->historiqueStatutLignes->contains($historiqueStatutLigne)) {
            $this->historiqueStatutLignes->add($historiqueStatutLigne);
            $historiqueStatutLigne->setLigne($this);
        }

        return $this;
    }

    public function removeHistoriqueStatutLigne(HistoriqueStatutLigne $historiqueStatutLigne): static
    {
        if ($this->historiqueStatutLignes->removeElement($historiqueStatutLigne)) {
            // set the owning side to null (unless already changed)
            if ($historiqueStatutLigne->getLigne() === $this) {
                $historiqueStatutLigne->setLigne(null);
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
            $voyage->setLigne($this);
        }

        return $this;
    }

    public function removeVoyage(Voyage $voyage): static
    {
        if ($this->voyages->removeElement($voyage)) {
            // set the owning side to null (unless already changed)
            if ($voyage->getLigne() === $this) {
                $voyage->setLigne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TauxCommission>
     */
    public function getTauxCommissions(): Collection
    {
        return $this->tauxCommissions;
    }

    public function addTauxCommission(TauxCommission $tauxCommission): static
    {
        if (!$this->tauxCommissions->contains($tauxCommission)) {
            $this->tauxCommissions->add($tauxCommission);
            $tauxCommission->setLigne($this);
        }

        return $this;
    }

    public function removeTauxCommission(TauxCommission $tauxCommission): static
    {
        if ($this->tauxCommissions->removeElement($tauxCommission)) {
            // set the owning side to null (unless already changed)
            if ($tauxCommission->getLigne() === $this) {
                $tauxCommission->setLigne(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tarif>
     */
    public function getTarifs(): Collection
    {
        return $this->tarifs;
    }

    public function addTarif(Tarif $tarif): static
    {
        if (!$this->tarifs->contains($tarif)) {
            $this->tarifs->add($tarif);
            $tarif->setLigne($this);
        }

        return $this;
    }

    public function removeTarif(Tarif $tarif): static
    {
        if ($this->tarifs->removeElement($tarif)) {
            // set the owning side to null (unless already changed)
            if ($tarif->getLigne() === $this) {
                $tarif->setLigne(null);
            }
        }

        return $this;
    }

    public function getDistanceEnKm(): ?string
    {
        return $this->distance_en_km;
    }

    public function setDistanceEnKm(string $distance_en_km): static
    {
        $this->distance_en_km = $distance_en_km;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }
}
