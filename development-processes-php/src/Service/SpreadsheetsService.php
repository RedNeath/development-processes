<?php
// src/Service/DriveService.php

namespace App\Service;

use App\Exception\SpreadsheetNotFoundException;
use Google\Service\Sheets;
use Google\Service\Sheets\Spreadsheet;
use Google\Service\Sheets\ValueRange;
use Google_Client;

class SpreadsheetsService
{
    private ?Sheets $distantSheetService = null;

    /**
     * Lit les données d'un fichier Google Sheet à l'url donnée.
     * 
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetUrl L'url de partage du fichier Google Sheets.
     * 
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @return array La feuille sous forme de tableau à 3 dimensions. La première
     * concerne la feuille du fichier, la deuxième la ligne de la feuille et la
     * troisième concerne la colonne.
     */
    public function readSpreadsheetData(Google_Client $client, string $spreadsheetUrl): array
    {
        $spreadsheet = $this->getSpreadsheet($client, $spreadsheetUrl);
        $spreadsheetData = [];

        foreach ($spreadsheet->getSheets() as $sheet) {
            $sheetTitle = $sheet->getProperties()->title;
            $range = "'".$sheetTitle."'!A:ZZ";

            $response = $this->distantSheetService
                ->spreadsheets_values
                ->get($spreadsheet->getSpreadsheetId(), $range);

            $spreadsheetData[$sheetTitle] = ['range' => 'A:ZZ', 'data' => $response->getValues()];
        }

        return $spreadsheetData;
    }

    /**
     * Récupère le fichier Google Sheets depuis l'url donné, et initialise le
     * service Sheets distant.
     * 
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetUrl L'url de partage du fichier Google Sheets.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @return Spreadsheet Le spreadsheet correspondant à l'url de partage.
     */
    public function getSpreadsheet(Google_Client $client, string $spreadsheetUrl): Spreadsheet
    {
        $this->distantSheetService = new Sheets($client);
        $spreadsheetId = $this->extractSpreadsheetId($spreadsheetUrl);

        $spreadsheet = $this->distantSheetService->spreadsheets->get($spreadsheetId);

        if (is_null($spreadsheet)) {
            throw new SpreadsheetNotFoundException("Spreadsheet not found", $spreadsheetId, $spreadsheetUrl);
        }

        return $spreadsheet;
    }
    
    /**
     * Extrait l'identifiant du fichier Google Sheets depuis son url de partage.
     *
     * @param string $url L'url vers le spreadsheet google sheet.
     *
     * @return string L'id du spreadsheet.
     */
    public function extractSpreadsheetId(string $url): string
    {
        preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $matches);
        return $matches[1] ?? $url;
    }

    /**
     * Ecrit les valeurs données à la range donnée dans le fichier Google Sheets
     * spécifié.
     * 
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetUrl L'url de partage vers le fichier à modifier.
     * @param string $range La range de cellules à modifier
     * @param array $data Les données à mettre dans les cellules à modifier.
     */
    public function writeToRange(Google_Client $client, string $spreadsheetUrl, string $range, array $data): void {
        $spreadsheet = $this->getSpreadsheet($client, $spreadsheetUrl);

        $body = new ValueRange([
            'values' => $data
        ]);

        // Ajout explicite du paramètre valueInputOption
        $params = [
            'valueInputOption' => 'USER_ENTERED'
        ];

        $this->distantSheetService->spreadsheets_values->update(
            $spreadsheet->getSpreadsheetId(),
            $range,
            $body,
            $params
        );
    }
}
