<?php

namespace App\Service\Spreadsheets;

class Sheet
{
    public ?string $id;
    public string $range;
    public array $data;

    public function __construct(?string $id, string $range, array $data)
    {
        $this->id = $id;
        $this->range = $range;
        $this->data = $data;
    }

    /**
     * Extrait le nom de la feuille d'un fichier Sheets depuis la range dans
     * laquelle on souhaite écrire.
     *
     * @return string Le nom de la feuille.
     */
    public function getName(): string
    {
        return explode("'", $this->range)[1];
    }
}