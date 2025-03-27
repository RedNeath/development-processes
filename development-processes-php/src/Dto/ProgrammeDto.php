<?php

namespace App\Dto;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProgrammeDto',
    description: 'Représentation simplifiée d\'un programme'
)]
class ProgrammeDto
{
    #[OA\Property(description: 'Le nom du programme', type: 'string')]
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
