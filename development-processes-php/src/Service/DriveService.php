<?php
// src/Service/DriveService.php

namespace App\Service;

use Google\Service\Drive;
use Google\Service\Sheets;
use Google_Client;

class DriveService
{
    public function resolvePath(string $path, Google_Client $client): ?array
    {



        $response = $this->readEntireSpreadsheet($this->extractSpreadsheetId($path),$client);

        return $response ?? [];
    }

    public function readEntireSpreadsheet(string $spreadsheetId, Google_Client $client): array
    {
        $client->addScope(Sheets::SPREADSHEETS);
        $client->setDeveloperKey("AIzaSyDvovtEBn_h-MVXjTC3w3cj6x-Hvww0fQQ");
        $service = new Sheets($client);
        $spreadsheet = $service->spreadsheets->get($spreadsheetId);
        $data = [];

        foreach ($spreadsheet->getSheets() as $sheet) {
            $sheetTitle = $sheet->getProperties()->title;
            $range = "'".$sheetTitle."'!A:ZZ";
            $response = $service->spreadsheets_values->get($spreadsheetId, $range);
            $data[$sheetTitle] = $response->getValues();
        }

        return $data;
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

    private function extractSpreadsheetId(string $url): string
    {
        preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $matches);
        return $matches[1] ?? $url;
    }
}
