<?php

namespace App\Entity;

use App\Repository\ClientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $telephone = null;

    #[ORM\ManyToOne(inversedBy: 'clients')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Colis>
     */
    #[ORM\OneToMany(targetEntity: Colis::class, mappedBy: 'expediteur', orphanRemoval: true)]
    private Collection $colisEnvoye;

    /**
     * @var Collection<int, Colis>
     */
    #[ORM\OneToMany(targetEntity: Colis::class, mappedBy: 'destinataire', orphanRemoval: true)]
    private Collection $colisRecu;

    /**
     * @var Collection<int, DocumentFinancier>
     */
    #[ORM\OneToMany(targetEntity: DocumentFinancier::class, mappedBy: 'client', orphanRemoval: true)]
    private Collection $documentFinanciers;

    public function __construct()
    {
        $this->colisEnvoye = new ArrayCollection();
        $this->colisRecu = new ArrayCollection();
        $this->documentFinanciers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): static
    {
        $this->prenom = $prenom;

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
     * @return Collection<int, Colis>
     */
    public function getColisEnvoye(): Collection
    {
        return $this->colisEnvoye;
    }

    public function addColisEnvoye(Colis $coli): static
    {
        if (!$this->colisEnvoye->contains($coli)) {
            $this->colisEnvoye->add($coli);
            $coli->setExpediteur($this);
        }

        return $this;
    }

    public function removeColisEnvoye(Colis $coli): static
    {
        if ($this->colisEnvoye->removeElement($coli)) {
            // set the owning side to null (unless already changed)
            if ($coli->getExpediteur() === $this) {
                $coli->setExpediteur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Colis>
     */
    public function getColisRecu(): Collection
    {
        return $this->colisRecu;
    }

    public function addColisRecu(Colis $colisRecu): static
    {
        if (!$this->colisRecu->contains($colisRecu)) {
            $this->colisRecu->add($colisRecu);
            $colisRecu->setDestinataire($this);
        }

        return $this;
    }

    public function removeColisRecu(Colis $colisRecu): static
    {
        if ($this->colisRecu->removeElement($colisRecu)) {
            // set the owning side to null (unless already changed)
            if ($colisRecu->getDestinataire() === $this) {
                $colisRecu->setDestinataire(null);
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
            $documentFinancier->setClient($this);
        }

        return $this;
    }

    public function removeDocumentFinancier(DocumentFinancier $documentFinancier): static
    {
        if ($this->documentFinanciers->removeElement($documentFinancier)) {
            // set the owning side to null (unless already changed)
            if ($documentFinancier->getClient() === $this) {
                $documentFinancier->setClient(null);
            }
        }

        return $this;
    }
}
