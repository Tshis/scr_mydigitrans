<?php

namespace App\Entity;

use App\Repository\ColisRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ColisRepository::class)]
class Colis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $poids_kg = null;

    #[ORM\Column]
    private ?float $prix = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\ManyToOne(inversedBy: 'colis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Voyage $voyage = null;

    #[ORM\ManyToOne(inversedBy: 'colis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\ManyToOne(inversedBy: 'colis')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $expediteur = null;

    #[ORM\ManyToOne(inversedBy: 'colisRecu')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $destinataire = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Devise $devise = null;

    /**
     * @var Collection<int, HistoriqueStatutColis>
     */
    #[ORM\OneToMany(targetEntity: HistoriqueStatutColis::class, mappedBy: 'colis', orphanRemoval: true)]
    private Collection $historiqueStatutColis;

    public function __construct()
    {
        $this->historiqueStatutColis = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPoidsKg(): ?string
    {
        return $this->poids_kg;
    }

    public function setPoidsKg(string $poids_kg): static
    {
        $this->poids_kg = $poids_kg;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): static
    {
        $this->prix = $prix;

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

    public function getCreateAt(): ?\DateTimeImmutable
    {
        return $this->createAt;
    }

    public function setCreateAt(\DateTimeImmutable $createAt): static
    {
        $this->createAt = $createAt;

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

    public function getVoyage(): ?Voyage
    {
        return $this->voyage;
    }

    public function setVoyage(?Voyage $voyage): static
    {
        $this->voyage = $voyage;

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

    public function getExpediteur(): ?Client
    {
        return $this->expediteur;
    }

    public function setExpediteur(?Client $expediteur): static
    {
        $this->expediteur = $expediteur;

        return $this;
    }

    public function getDestinataire(): ?Client
    {
        return $this->destinataire;
    }

    public function setDestinataire(?Client $destinataire): static
    {
        $this->destinataire = $destinataire;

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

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

    /**
     * @return Collection<int, HistoriqueStatutColis>
     */
    public function getHistoriqueStatutColis(): Collection
    {
        return $this->historiqueStatutColis;
    }

    public function addHistoriqueStatutColi(HistoriqueStatutColis $historiqueStatutColi): static
    {
        if (!$this->historiqueStatutColis->contains($historiqueStatutColi)) {
            $this->historiqueStatutColis->add($historiqueStatutColi);
            $historiqueStatutColi->setColis($this);
        }

        return $this;
    }

    public function removeHistoriqueStatutColi(HistoriqueStatutColis $historiqueStatutColi): static
    {
        if ($this->historiqueStatutColis->removeElement($historiqueStatutColi)) {
            // set the owning side to null (unless already changed)
            if ($historiqueStatutColi->getColis() === $this) {
                $historiqueStatutColi->setColis(null);
            }
        }

        return $this;
    }
}
