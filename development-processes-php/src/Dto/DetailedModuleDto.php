<?php

namespace App\Dto;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DetailedModuleDto',
    description: 'Représentation complète d\'un module'
)]
class DetailedModuleDto
{
    #[OA\Property(description: 'Le nom du programme', type: 'string')]
    public string $name;

    #[OA\Property(description: 'L\'image du module', type: 'string')]
    public string $image;

    #[OA\Property(
        description: 'Les exercices du module',
        type: 'array',
        items: new OA\Items(
            ref: new Model(type: ExerciseDto::class)
        )
    )]
    public array $exercises;

    public function __construct(string $name, string $image, array $exercises)
    {
        $this->name = $name;
        $this->image = $image;
        $this->exercises = $exercises;
    }
}
