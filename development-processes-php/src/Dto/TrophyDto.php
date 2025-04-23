<?php

namespace App\Dto;

use DateTimeInterface;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TrophyDto',
    description: 'Représentation d\'un trophée obtenu par l\'utilisateur'
)]
class TrophyDto
{
    #[OA\Property(description: 'L\'identifiant unique du trophée', type: 'integer')]
    public int $id;

    #[OA\Property(description: 'Le nom de l\'objet du trophée (nom de l\'exercice ou nom du programme)', type: 'string')]
    public string $name;

    #[OA\Property(description: 'La date d\'acquisition du trophée', type: 'integer')]
    public int $earningDate;

    #[OA\Property(description: 'Le type de l\'objet du trophée (Programme ou Challenge)', type: 'string')]
    public string $type;

    public function __construct(
        int               $id,
        string            $name,
        DateTimeInterface $earningDate,
        string            $type,
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->earningDate = $earningDate->getTimestamp();
        $this->type = $type;
    }
}
