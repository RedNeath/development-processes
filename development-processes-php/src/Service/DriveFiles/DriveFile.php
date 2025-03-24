<?php

namespace App\Service\DriveFiles;

/**
 * Un object contenant les informations qui nous intéressent parmi celles
 * transmises par l'API Google.
 */
class DriveFile
{
    public string $id;
    public string $kind;
    public string $mimeType;
    public string $name;

    public function __construct(string $id, string $kind, string $mimeType, string $name)
    {
        $this->id = $id;
        $this->kind = $kind;
        $this->mimeType = $mimeType;
        $this->name = $name;
    }
}