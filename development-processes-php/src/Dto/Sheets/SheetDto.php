<?php

namespace App\Dto\Sheets;

use OpenApi\Attributes as OA;
use OpenApi\Attributes\Items;

#[OA\Schema(
    schema: 'SheetDto',
    description: 'Un objet les informations d\'une feuille d\'un fichier Google Sheets'
)]
class SheetDto
{
    #[OA\Property(description: 'Le nom de la feuille', type: 'string')]
    public string $name;

    #[OA\Property(description: 'La range des données au format excel', type: 'string')]
    public string $range;

    #[OA\Property(
        description: 'Les données de la feuille courante',
        type: 'array',
        items: new Items(
            type: 'array',
            items: new Items(
                type: 'string'
            )
        )
    )]
    public ?array $data;

    public function __construct(string $name, string $range, ?array $data)
    {
        $this->name = $name;
        $this->range = $range;
        $this->data = $data;
    }
}