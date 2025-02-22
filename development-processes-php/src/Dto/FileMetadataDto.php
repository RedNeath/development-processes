<?php

namespace App\Dto;

use OpenApi\Attributes as OA;

class FileMetadataDto
{
    #[OA\Property(
        description: "Identifiant unique Google Drive",
        type: "string",
        example: "1XyZAbCdEfGhIjKlMnOpQrStUvWxYz"
    )]
    public string $id;

    #[OA\Property(
        description: "Nom du fichier/dossier",
        type: "string",
        example: "rapport.pdf"
    )]
    public string $name;

    #[OA\Property(
        description: "Type de ressource",
        type: "string",
        enum: ["file", "folder"],
        example: "file"
    )]
    public string $type;

    public function __construct(string $id, string $name, string $type)
    {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
    }
}
