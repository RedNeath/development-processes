<?php

namespace App\Dto;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DetailedProgrammeDto',
    description: 'Représentation complète d\'un programme'
)]
class DetailedProgrammeDto
{
    #[OA\Property(description: 'Le nom du programme', type: 'string')]
    public string $name;

    #[OA\Property(description: 'Le nom du responsable du programme', type: 'string')]
    public string $personInCharge;

    #[OA\Property(
        description: 'Les modules du programme',
        type: 'array',
        items: new OA\Items(
            ref: new Model(type: ModuleDto::class)
        )
    )]
    public array $modules;

    public function __construct(string $name, string $personInCharge, array $modules)
    {
        $this->name = $name;
        $this->personInCharge = $personInCharge;
        $this->modules = $modules;
    }
}
