<?php

namespace App\Dto;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CommentDto',
    description: 'Représente un commentaire sur un exercice'
)]
class CommentDto
{
    #[OA\Property(description: 'L\'auteur du commentaire', type: 'string')]
    public string $author;

    #[OA\Property(description: 'Le texte du commentaire', type: 'string')]
    public string $comment;

    public function __construct(
        string $author,
        string $comment,
    )
    {
        $this->author = $author;
        $this->comment = $comment;
    }
}
