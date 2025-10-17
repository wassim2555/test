<?php

namespace App\Entity;

use App\Repository\UsinewassimmeddebRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsinewassimmeddebRepository::class)]
#[ORM\Table(name: 'usine_wassim_meddeb')]
class Usinewassimmeddeb
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $nbmateriel = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateproduction = null;

    #[ORM\Column]
    private ?bool $statut = null;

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

    public function getNbmateriel(): ?int
    {
        return $this->nbmateriel;
    }

    public function setNbmateriel(int $nbmateriel): static
    {
        $this->nbmateriel = $nbmateriel;
        return $this;
    }

    public function getDateproduction(): ?\DateTimeInterface
    {
        return $this->dateproduction;
    }

    public function setDateproduction(\DateTimeInterface $dateproduction): static
    {
        $this->dateproduction = $dateproduction;
        return $this;
    }

    public function isStatut(): ?bool
    {
        return $this->statut;
    }

    public function setStatut(bool $statut): static
    {
        $this->statut = $statut;
        return $this;
    }
}
