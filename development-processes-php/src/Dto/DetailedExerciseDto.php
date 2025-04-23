<?php

namespace App\Dto;

use DateTimeInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DetailedExerciseDto',
    description: 'Représentation complète d\'un exercice'
)]
class DetailedExerciseDto
{
    #[OA\Property(description: 'Le titre de l\'exercice', type: 'string')]
    public string $title;

    #[OA\Property(description: 'La description de l\'exercice', type: 'string')]
    public string $description;

    #[OA\Property(description: 'Le module parent de l\'exercice', type: 'string')]
    public string $parentModule;

    #[OA\Property(description: 'La durée de l\'exercice', type: 'string')]
    public string $duration;

    #[OA\Property(description: 'La ressource liée à l\'exercice', type: 'string')]
    public string $resourceLink;

    #[OA\Property(description: 'L\'avancement de l\'exercice', type: 'string')]
    public string $progressState;

    #[OA\Property(description: 'La date théorique de début de l\'exercice', type: 'integer')]
    public ?int $theoreticalStartDate;

    #[OA\Property(description: 'La date théorique de fin de l\'exercice', type: 'integer')]
    public ?int $theoreticalEndDate;

    #[OA\Property(description: 'La date effective de début de l\'exercice', type: 'integer')]
    public ?int $practicalStartDate;

    #[OA\Property(description: 'La date effective de fin de l\'exercice', type: 'integer')]
    public ?int $practicalEndDate;

    #[OA\Property(description: 'Le type de l\'exercice', type: 'string')]
    public string $type;

    #[OA\Property(
        description: 'Les commentaires sur l\'exercice',
        type: 'array',
        items: new OA\Items(
            ref: new Model(type: CommentDto::class)
        )
    )]
    public array $comments;

    public function __construct(
        string             $title,
        string             $description,
        string             $parentModule,
        string             $duration,
        string             $resourceLink,
        string             $progressState,
        ?DateTimeInterface $theoreticalStartDate,
        ?DateTimeInterface $theoreticalEndDate,
        ?DateTimeInterface $practicalStartDate,
        ?DateTimeInterface $practicalEndDate,
        string             $type,
        array              $comments,
    )
    {
        $this->title = $title;
        $this->description = $description;
        $this->parentModule = $parentModule;
        $this->duration = $duration;
        $this->resourceLink = $resourceLink;
        $this->progressState = $progressState;
        $this->theoreticalStartDate = $theoreticalStartDate?->getTimestamp();
        $this->theoreticalEndDate = $theoreticalEndDate?->getTimestamp();
        $this->practicalStartDate = $practicalStartDate?->getTimestamp();
        $this->practicalEndDate = $practicalEndDate?->getTimestamp();
        $this->type = $type;
        $this->comments = $comments;
    }
}
