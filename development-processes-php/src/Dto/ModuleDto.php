<?php

namespace App\Dto;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ModuleDto',
    description: 'Représentation simplifiée d\'un module'
)]
class ModuleDto
{
    #[OA\Property(description: 'Le nom du module', type: 'string')]
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
