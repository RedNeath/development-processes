<?php
// src/Service/DriveService.php

namespace App\Service;

use Google\Service\Drive;
use Google_Client;

class DriveService
{
    public function resolvePath(string $path, Google_Client $client): ?array
    {
        $drive = new Drive($client);


        $normalizedPath = $this->normalizePath($path);
        $segments = explode('/', $normalizedPath);
        $currentId = 'root';
        $finalFile = null;

        foreach ($segments as $segment) {
            if (empty($segment)) continue;

            $result = $drive->files->listFiles([
                'q' => $this->buildSearchQuery($segment, $currentId),
                'fields' => 'files(id,name,mimeType)',
                'pageSize' => 2
            ]);

            if (count($result->getFiles()) !== 1) {
                return null;
            }

            $finalFile = $result->getFiles()[0];
            $currentId = $finalFile->getId();
        }

        return $finalFile ? [
            'id' => $finalFile->getId(),
            'name' => $finalFile->getName(),
            'type' => $this->determineFileType($finalFile->getMimeType())
        ] : null;
    }

    public function getFileContents(string $fileId, string $accessToken): string
    {
        $client = $this->createAuthenticatedClient($accessToken);
        $drive = new Drive($client);

        $response = $drive->files->get($fileId, ['alt' => 'media']);
        return $response->getBody()->getContents();
    }

    private function buildSearchQuery(string $name, string $parentId): string
    {
        return sprintf(
            "name = '%s' and '%s' in parents and trashed = false",
            $this->escapeQueryParameter($name),
            $parentId
        );
    }

    private function escapeQueryParameter(string $value): string
    {
        return str_replace(
            ["'", "\\"],
            ["\\'", "\\\\"],
            $value
        );
    }

    private function determineFileType(string $mimeType): string
    {
        return str_contains($mimeType, 'folder') ? 'folder' : 'file';
    }

    private function normalizePath(string $path): string
    {
        $path = trim($path, '/');

        if (empty($path)) {
            throw new \InvalidArgumentException('Le chemin ne peut pas être vide');
        }

        return $path;
    }
}
