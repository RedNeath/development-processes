<?php
// src/Service/DriveService.php

namespace App\Service;

use App\Exception\SpreadSheetNotFound;
use Google\Service\Sheets;
use Google_Client;

class DriveService
{
    public function resolvePath(string $path, Google_Client $client): ?array
    {
        $response = $this->readEntireSpreadsheet($this->extractSpreadsheetId($path),$client);
        if ($response == null){
            throw new SpreadSheetNotFound("Spreadsheet not found",$path);
        }
        return $response ?? [];
    }

    public function readEntireSpreadsheet(string $spreadsheetId, Google_Client $client): array
    {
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
    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $url L'uri vers le spreadsheet google sheet.
     *
     * @return String id du spreadsheet.
     */
    public function extractSpreadsheetId(string $url): string
    {
        preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $matches);
        return $matches[1] ?? $url;
    }

    public function writeCustomRanges(string $spreadsheetId, array $data, Google_Client $client): void
    {
        $spreadsheetId = $this->extractSpreadsheetId($spreadsheetId);
        $this->writeToRange(
            $client,
            $spreadsheetId,
            'Exercice',
            'A1:B2',
            [[1], [2, 3]], // Format 2D obligatoire
        );
        foreach ($data as $fullRange => $values) {
            if (!str_contains($fullRange, '!')) {
                throw new \InvalidArgumentException("Format 'Feuille!A1:Z10' requis pour la clé : $fullRange");
            }

            [$sheetName, $range] = explode('!', $fullRange, 2);

            $normalizedData = $this->normalizeSheetData($values);

            if ($normalizedData === null) {
                $this->clearSpecificRange($client, $spreadsheetId, $sheetName, $range);
            } else {
                $this->writeToRange($client, $spreadsheetId, $sheetName, $range, $normalizedData);
            }
        }
    }

    private function normalizeSheetData($rawData): ?array
    {
        if ($rawData === null) return null;

        if (!is_array($rawData)) {
            throw new \InvalidArgumentException('Les données doivent être un tableau');
        }

        return array_map(function($row) {
            return is_array($row) ? $row : [$row];
        }, $rawData);
    }


    public function writeToRange(
        Google_Client $client,
        string $spreadsheetId,
        string $sheetName,
        string $range,
        array $data
    ): void {
        $service = new Sheets($client);

        $body = new Sheets\ValueRange([
            'values' => $data
        ]);

        // Ajout explicite du paramètre valueInputOption
        $params = [
            'valueInputOption' => 'USER_ENTERED' // ou 'RAW'
        ];

        $service->spreadsheets_values->update(
            $spreadsheetId,
            "'$sheetName'!$range",
            $body,
            $params // <-- Paramètre crucial ici
        );
    }

    private function clearSpecificRange(
        Google_Client $client,
        string $spreadsheetId,
        string $sheet,
        string $range
    ): void {
        $fullRange = "'{$sheet}'!{$range}";
        $service = new Sheets($client);
        $service->spreadsheets_values->clear(
            $spreadsheetId,
            $fullRange,
            new Sheets\ClearValuesRequest()
        );
    }


}
