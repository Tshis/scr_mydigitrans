<?php

namespace App\Entity;

use App\Repository\DocumentFinancierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DocumentFinancierRepository::class)]
class DocumentFinancier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $typeDocument = null;

    #[ORM\Column]
    private ?float $montant = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Devise $devise = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\ManyToOne(inversedBy: 'documentFinanciers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(length: 255)]
    private ?string $modeVente = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'documentFinanciers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Voyage $voyage = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Siege $siege = null;

    #[ORM\Column]
    private ?float $equivalent_en_usd = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\ManyToOne(inversedBy: 'documentFinanciers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Antenne $antenne = null;

    /**
     * @var Collection<int, HistoriqueStatutDocumentFinancier>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueStatutDocumentFinancier::class, mappedBy: 'document', orphanRemoval: true)]
    private Collection $historiqueStatutDocumentFinanciers;

    /**
     * @var Collection<int, Paiement>
     */
    #[ORM\OneToMany(targetEntity: Paiement::class, mappedBy: 'document', orphanRemoval: true)]
    private Collection $paiements;

    /**
     * @var Collection<int, Commission>
     */
    #[ORM\OneToMany(targetEntity: Commission::class, mappedBy: 'document', orphanRemoval: true)]
    private Collection $commissions;

    public function __construct()
    {
        $this->historiqueStatutDocumentFinanciers = new ArrayCollection();
        $this->paiements = new ArrayCollection();
        $this->commissions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeDocument(): ?string
    {
        return $this->typeDocument;
    }

    public function setTypeDocument(string $typeDocument): static
    {
        $this->typeDocument = $typeDocument;

        return $this;
    }

    public function getMontant(): ?float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getDevise(): ?Devise
    {
        return $this->devise;
    }

    public function setDevise(?Devise $devise): static
    {
        $this->devise = $devise;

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

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getModeVente(): ?string
    {
        return $this->modeVente;
    }

    public function setModeVente(string $modeVente): static
    {
        $this->modeVente = $modeVente;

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

    public function getVoyage(): ?Voyage
    {
        return $this->voyage;
    }

    public function setVoyage(?Voyage $voyage): static
    {
        $this->voyage = $voyage;

        return $this;
    }

    public function getSiege(): ?Siege
    {
        return $this->siege;
    }

    public function setSiege(Siege $siege): static
    {
        $this->siege = $siege;

        return $this;
    }

    public function getEquivalentEnUsd(): ?float
    {
        return $this->equivalent_en_usd;
    }

    public function setEquivalentEnUsd(float $equivalent_en_usd): static
    {
        $this->equivalent_en_usd = $equivalent_en_usd;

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

    public function getAntenne(): ?Antenne
    {
        return $this->antenne;
    }

    public function setAntenne(?Antenne $antenne): static
    {
        $this->antenne = $antenne;

        return $this;
    }

    /**
     * @return Collection<int, HistoriqueStatutDocumentFinancier>
     */
    public function getHistoriqueStatutDocumentFinanciers(): Collection
    {
        return $this->historiqueStatutDocumentFinanciers;
    }

    public function addHistoriqueStatutDocumentFinancier(HistoriqueStatutDocumentFinancier $historiqueStatutDocumentFinancier): static
    {
        if (!$this->historiqueStatutDocumentFinanciers->contains($historiqueStatutDocumentFinancier)) {
            $this->historiqueStatutDocumentFinanciers->add($historiqueStatutDocumentFinancier);
            $historiqueStatutDocumentFinancier->setDocument($this);
        }

        return $this;
    }

    public function removeHistoriqueStatutDocumentFinancier(HistoriqueStatutDocumentFinancier $historiqueStatutDocumentFinancier): static
    {
        if ($this->historiqueStatutDocumentFinanciers->removeElement($historiqueStatutDocumentFinancier)) {
            // set the owning side to null (unless already changed)
            if ($historiqueStatutDocumentFinancier->getDocument() === $this) {
                $historiqueStatutDocumentFinancier->setDocument(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getPaiements(): Collection
    {
        return $this->paiements;
    }

    public function addPaiement(Paiement $paiement): static
    {
        if (!$this->paiements->contains($paiement)) {
            $this->paiements->add($paiement);
            $paiement->setDocument($this);
        }

        return $this;
    }

    public function removePaiement(Paiement $paiement): static
    {
        if ($this->paiements->removeElement($paiement)) {
            // set the owning side to null (unless already changed)
            if ($paiement->getDocument() === $this) {
                $paiement->setDocument(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Commission>
     */
    public function getCommissions(): Collection
    {
        return $this->commissions;
    }

    public function addCommission(Commission $commission): static
    {
        if (!$this->commissions->contains($commission)) {
            $this->commissions->add($commission);
            $commission->setDocument($this);
        }

        return $this;
    }

    public function removeCommission(Commission $commission): static
    {
        if ($this->commissions->removeElement($commission)) {
            // set the owning side to null (unless already changed)
            if ($commission->getDocument() === $this) {
                $commission->setDocument(null);
            }
        }

        return $this;
    }
}
