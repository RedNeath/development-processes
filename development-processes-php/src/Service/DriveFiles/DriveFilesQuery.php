<?php

namespace App\Service\DriveFiles;

/**
 * Une classe représentant les résultats d'une query vers l'API Google Drive.
 */
class DriveFilesQuery
{
    public bool $incompleteSearch;
    public string $kind;
    public string $nextPageToken;
    public array $files;

    public function __construct(
        bool   $incompleteSearch,
        string $kind,
        string $nextPageToken,
        array  $files
    )
    {
        $this->incompleteSearch = $incompleteSearch;
        $this->kind = $kind;
        $this->nextPageToken = $nextPageToken;
        $this->files = $files;
    }
}