<?php

namespace App\Entity;

use App\Repository\AgenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AgenceRepository::class)]
class Agence
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * agence de transport(transporteur) ou 
     * une agence de intermediaire de vente de billet (un commissionnaire sur les ventes des billets des transporteur)
     * ou agence hybride (fait le transport et vend les billets pour d'autres agences)
     */
    #[ORM\Column(length: 255)]
    private ?string $typeAgence = null;

    #[ORM\Column(length: 255)]
    private ?string $telephone = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, Antenne>
     */
    #[ORM\OneToMany(targetEntity: Antenne::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $antennes;

    /**
     * @var Collection<int, Ligne>
     */
    #[ORM\OneToMany(targetEntity: Ligne::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $lignes;

    /**
     * @var Collection<int, Voyage>
     */
    #[ORM\OneToMany(targetEntity: Voyage::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $voyages;

    /**
     * @var Collection<int, Client>
     */
    #[ORM\OneToMany(targetEntity: Client::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $clients;

    /**
     * @var Collection<int, Colis>
     */
    #[ORM\OneToMany(targetEntity: Colis::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $colis;

    /**
     * @var Collection<int, Devise>
     */
    #[ORM\OneToMany(targetEntity: Devise::class, mappedBy: 'agence')]
    private Collection $devises;

    /**
     * @var Collection<int, TauxCommission>
     */
    #[ORM\OneToMany(targetEntity: TauxCommission::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $tauxCommissions;

    /**
     * @var Collection<int, Commission>
     */
    #[ORM\OneToMany(targetEntity: Commission::class, mappedBy: 'beneficiaire', orphanRemoval: true)]
    private Collection $commissions;

    /**
     * @var Collection<int, Tarif>
     */
    #[ORM\OneToMany(targetEntity: Tarif::class, mappedBy: 'agence', orphanRemoval: true)]
    private Collection $tarifs;

    public function __construct()
    {
        $this->antennes = new ArrayCollection();
        $this->lignes = new ArrayCollection();
        $this->voyages = new ArrayCollection();
        $this->clients = new ArrayCollection();
        $this->colis = new ArrayCollection();
        $this->devises = new ArrayCollection();
        $this->tauxCommissions = new ArrayCollection();
        $this->commissions = new ArrayCollection();
        $this->tarifs = new ArrayCollection();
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

    public function getTypeAgence(): ?string
    {
        return $this->typeAgence;
    }

    public function setTypeAgence(string $typeAgence): static
    {
        $this->typeAgence = $typeAgence;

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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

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
     * @return Collection<int, Antenne>
     */
    public function getAntennes(): Collection
    {
        return $this->antennes;
    }

    public function addAntenne(Antenne $antenne): static
    {
        if (!$this->antennes->contains($antenne)) {
            $this->antennes->add($antenne);
            $antenne->setAgence($this);
        }

        return $this;
    }

    public function removeAntenne(Antenne $antenne): static
    {
        if ($this->antennes->removeElement($antenne)) {
            // set the owning side to null (unless already changed)
            if ($antenne->getAgence() === $this) {
                $antenne->setAgence(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Ligne>
     */
    public function getLignes(): Collection
    {
        return $this->lignes;
    }

    public function addLigne(Ligne $ligne): static
    {
        if (!$this->lignes->contains($ligne)) {
            $this->lignes->add($ligne);
            $ligne->setAgence($this);
        }

        return $this;
    }

    public function removeLigne(Ligne $ligne): static
    {
        if ($this->lignes->removeElement($ligne)) {
            // set the owning side to null (unless already changed)
            if ($ligne->getAgence() === $this) {
                $ligne->setAgence(null);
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
            $voyage->setAgence($this);
        }

        return $this;
    }

    public function removeVoyage(Voyage $voyage): static
    {
        if ($this->voyages->removeElement($voyage)) {
            // set the owning side to null (unless already changed)
            if ($voyage->getAgence() === $this) {
                $voyage->setAgence(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Client>
     */
    public function getClients(): Collection
    {
        return $this->clients;
    }

    public function addClient(Client $client): static
    {
        if (!$this->clients->contains($client)) {
            $this->clients->add($client);
            $client->setAgence($this);
        }

        return $this;
    }

    public function removeClient(Client $client): static
    {
        if ($this->clients->removeElement($client)) {
            // set the owning side to null (unless already changed)
            if ($client->getAgence() === $this) {
                $client->setAgence(null);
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
            $coli->setAgence($this);
        }

        return $this;
    }

    public function removeColi(Colis $coli): static
    {
        if ($this->colis->removeElement($coli)) {
            // set the owning side to null (unless already changed)
            if ($coli->getAgence() === $this) {
                $coli->setAgence(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Devise>
     */
    public function getDevises(): Collection
    {
        return $this->devises;
    }

    public function addDevise(Devise $devise): static
    {
        if (!$this->devises->contains($devise)) {
            $this->devises->add($devise);
            $devise->setAgence($this);
        }

        return $this;
    }

    public function removeDevise(Devise $devise): static
    {
        if ($this->devises->removeElement($devise)) {
            // set the owning side to null (unless already changed)
            if ($devise->getAgence() === $this) {
                $devise->setAgence(null);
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
            $tauxCommission->setAgence($this);
        }

        return $this;
    }

    public function removeTauxCommission(TauxCommission $tauxCommission): static
    {
        if ($this->tauxCommissions->removeElement($tauxCommission)) {
            // set the owning side to null (unless already changed)
            if ($tauxCommission->getAgence() === $this) {
                $tauxCommission->setAgence(null);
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
            $commission->setBeneficiaire($this);
        }

        return $this;
    }

    public function removeCommission(Commission $commission): static
    {
        if ($this->commissions->removeElement($commission)) {
            // set the owning side to null (unless already changed)
            if ($commission->getBeneficiaire() === $this) {
                $commission->setBeneficiaire(null);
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
            $tarif->setAgence($this);
        }

        return $this;
    }

    public function removeTarif(Tarif $tarif): static
    {
        if ($this->tarifs->removeElement($tarif)) {
            // set the owning side to null (unless already changed)
            if ($tarif->getAgence() === $this) {
                $tarif->setAgence(null);
            }
        }

        return $this;
    }
}
