<?php

namespace App\Entity;

use App\Repository\VoyageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoyageRepository::class)]
class Voyage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDepart = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $heureDepart = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateArivee = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $heureArrivee = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\ManyToOne(inversedBy: 'voyages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ligne $ligne = null;

    #[ORM\ManyToOne(inversedBy: 'voyages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Bus $bus = null;

    #[ORM\ManyToOne(inversedBy: 'voyages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, HistoriqueStatutVoyage>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueStatutVoyage::class, mappedBy: 'voyage', orphanRemoval: true)]
    private Collection $historiqueStatutVoyages;

    /**
     * @var Collection<int, Colis>
     */
    #[ORM\OneToMany(targetEntity: Colis::class, mappedBy: 'voyage')]
    private Collection $colis;

    /**
     * @var Collection<int, DocumentFinancier>
     */
    #[ORM\OneToMany(targetEntity: DocumentFinancier::class, mappedBy: 'voyage', orphanRemoval: true)]
    private Collection $documentFinanciers;

    public function __construct()
    {
        $this->historiqueStatutVoyages = new ArrayCollection();
        $this->colis = new ArrayCollection();
        $this->documentFinanciers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDepart(): ?\DateTime
    {
        return $this->dateDepart;
    }

    public function setDateDepart(\DateTime $dateDepart): static
    {
        $this->dateDepart = $dateDepart;

        return $this;
    }

    public function getHeureDepart(): ?\DateTime
    {
        return $this->heureDepart;
    }

    public function setHeureDepart(\DateTime $heureDepart): static
    {
        $this->heureDepart = $heureDepart;

        return $this;
    }

    public function getDateArivee(): ?\DateTime
    {
        return $this->dateArivee;
    }

    public function setDateArivee(\DateTime $dateArivee): static
    {
        $this->dateArivee = $dateArivee;

        return $this;
    }

    public function getHeureArrivee(): ?\DateTime
    {
        return $this->heureArrivee;
    }

    public function setHeureArrivee(\DateTime $heureArrivee): static
    {
        $this->heureArrivee = $heureArrivee;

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

    public function getLigne(): ?Ligne
    {
        return $this->ligne;
    }

    public function setLigne(?Ligne $ligne): static
    {
        $this->ligne = $ligne;

        return $this;
    }

    public function getBus(): ?Bus
    {
        return $this->bus;
    }

    public function setBus(?Bus $bus): static
    {
        $this->bus = $bus;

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
     * @return Collection<int, HistoriqueStatutVoyage>
     */
    public function getHistoriqueStatutVoyages(): Collection
    {
        return $this->historiqueStatutVoyages;
    }

    public function addHistoriqueStatutVoyage(HistoriqueStatutVoyage $historiqueStatutVoyage): static
    {
        if (!$this->historiqueStatutVoyages->contains($historiqueStatutVoyage)) {
            $this->historiqueStatutVoyages->add($historiqueStatutVoyage);
            $historiqueStatutVoyage->setVoyage($this);
        }

        return $this;
    }

    public function removeHistoriqueStatutVoyage(HistoriqueStatutVoyage $historiqueStatutVoyage): static
    {
        if ($this->historiqueStatutVoyages->removeElement($historiqueStatutVoyage)) {
            // set the owning side to null (unless already changed)
            if ($historiqueStatutVoyage->getVoyage() === $this) {
                $historiqueStatutVoyage->setVoyage(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Colis>
     */
    public function getColis(): Collection
    {
        return $this->colis;
    }

    public function addColi(Colis $coli): static
    {
        if (!$this->colis->contains($coli)) {
            $this->colis->add($coli);
            $coli->setVoyage($this);
        }

        return $this;
    }

    public function removeColi(Colis $coli): static
    {
        if ($this->colis->removeElement($coli)) {
            // set the owning side to null (unless already changed)
            if ($coli->getVoyage() === $this) {
                $coli->setVoyage(null);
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
            $documentFinancier->setVoyage($this);
        }

        return $this;
    }

    public function removeDocumentFinancier(DocumentFinancier $documentFinancier): static
    {
        if ($this->documentFinanciers->removeElement($documentFinancier)) {
            // set the owning side to null (unless already changed)
            if ($documentFinancier->getVoyage() === $this) {
                $documentFinancier->setVoyage(null);
            }
        }

        return $this;
    }
}
