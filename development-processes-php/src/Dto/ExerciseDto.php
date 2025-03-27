<?php

namespace App\Dto;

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

    public function __construct(string $name, string $progressState)
    {
        $this->name = $name;
        $this->progressState = $progressState;
    }
}
