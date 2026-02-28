<?php

namespace App\Entity;

use App\Repository\TauxCommissionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TauxCommissionRepository::class)]
class TauxCommission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'tauxCommissions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Agence $agence = null;

    #[ORM\ManyToOne(inversedBy: 'tauxCommissions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ligne $ligne = null;

    #[ORM\ManyToOne]
    private ?Agence $beneficiaire = null;

    #[ORM\Column]
    private ?float $taux_en_pourcentage = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getLigne(): ?Ligne
    {
        return $this->ligne;
    }

    public function setLigne(?Ligne $ligne): static
    {
        $this->ligne = $ligne;

        return $this;
    }

    public function getBeneficiaire(): ?Agence
    {
        return $this->beneficiaire;
    }

    public function setBeneficiaire(?Agence $beneficiaire): static
    {
        $this->beneficiaire = $beneficiaire;

        return $this;
    }

    public function getTauxEnPourcentage(): ?float
    {
        return $this->taux_en_pourcentage;
    }

    public function setTauxEnPourcentage(float $taux_en_pourcentage): static
    {
        $this->taux_en_pourcentage = $taux_en_pourcentage;

        return $this;
    }
}
