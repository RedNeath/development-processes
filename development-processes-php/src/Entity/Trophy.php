<?php

namespace App\Entity;

use App\Repository\TrophyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrophyRepository::class)]
class Trophy
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'trophies')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PatouneUser $patouneUser = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $earningDate = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatouneUser(): ?PatouneUser
    {
        return $this->patouneUser;
    }

    public function setPatouneUser(?PatouneUser $patouneUser): static
    {
        $this->patouneUser = $patouneUser;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEarningDate(): ?\DateTimeInterface
    {
        return $this->earningDate;
    }

    public function setEarningDate(\DateTimeInterface $earningDate): static
    {
        $this->earningDate = $earningDate;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }
}
