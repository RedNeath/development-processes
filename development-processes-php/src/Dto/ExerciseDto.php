<?php

namespace App\Dto;

use DateTimeInterface;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ExerciseDto',
    description: 'Représentation simplifiée d\'un exercice'
)]
class ExerciseDto
{
    #[OA\Property(description: 'Le nom de l\'exercice', type: 'string')]
    public string $name;

    #[OA\Property(description: 'Le statut de progression de l\'exercice', type: 'string')]
    public string $progressState;

    #[OA\Property(description: 'La date de début prévisionnelle de l\'exercice', type: 'integer')]
    public ?int $theoreticalStartDate;

    public function __construct(string $name, string $progressState, ?DateTimeInterface $theoreticalStartDate)
    {
        $this->name = $name;
        $this->progressState = $progressState;
        $this->theoreticalStartDate = $theoreticalStartDate?->getTimestamp();
    }
}
