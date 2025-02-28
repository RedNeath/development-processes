<?php
// src/Service/DriveService.php

namespace App\Service;

use Google\Service\Drive;
use Google_Client;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class DriveService
{
    private ?Drive $distantDriveService = null;

    public function __construct(
        private readonly ParameterBagInterface $parameters,
    ) {}

    public function initialiseDrive(Google_Client $client): void
    {
        $this->distantDriveService = new Drive($client);
    }
    
    /**
     * Extrait l'identifiant du document Google Drive depuis son url de partage.
     *
     * @param string $url L'url vers le drive google.
     *
     * @return string L'id du drive.
     */
    public function extractDocumentId(string $url): string
    {
        preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $matches);
        return $matches[1] ?? $url;
    }

    public function listRootFiles(Google_Client $client): array
    {
        $this->initialiseDrive($client);
        $rootId = $this->extractDocumentId(
            $this->parameters->get('google_data_root')
        );

        $rootDirectoryFiles = $this->distantDriveService->files->listFiles([
            "driveId" => $rootId,
            "corpora" => "drive",
            "includeItemsFromAllDrives" => true,
            "supportsAllDrives" => true
        ]);
        dump($rootDirectoryFiles);

        return $rootDirectoryFiles;
    }
}
