<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Service\DriveFiles\DriveFile;
use App\Service\Spreadsheets\Sheet;
use Google\Service\Exception;
use Google\Service\Sheets;
use Google\Service\Sheets\BatchUpdateSpreadsheetRequest;
use Google\Service\Sheets\Request as SheetsRequest;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google\Service\Sheets\Spreadsheet;
use Google\Service\Sheets\ValueRange;
use Google_Client;

class SpreadsheetsService
{
    /**
     * NE PAS UTILISER DIRECTEMENT ! PASSER PAR LA MÉTHODE getSheetService() !
     */
    private ?Sheets $distantSheetService = null;

    public function __construct(
        private readonly DriveService $driveService,
    )
    {
    }

    /**
     * Sorte d'imitation du patron singleton, mais pour l'attribut distantSheetService.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @return Sheets Le service Google Sheets (distant).
     */
    private function getSheetService(Google_Client $client): Sheets
    {
        if (null === $this->distantSheetService) {
            $this->distantSheetService = new Sheets($client);
        }

        return $this->distantSheetService;
    }

    /**
     * Lit les données d'un fichier Google Sheet à l'url donnée.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetUrl L'url de partage du fichier Google Sheets.
     *
     * @return array La feuille sous forme de tableau à 3 dimensions. La première
     * concerne la feuille du fichier, la deuxième la ligne de la feuille et la
     * troisième concerne la colonne.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws Exception Ne devrait jamais arriver.
     */
    public function readSpreadsheetData(Google_Client $client, string $spreadsheetUrl): array
    {
        $spreadsheetId = $this->extractSpreadsheetId($spreadsheetUrl);
        $spreadsheet = $this->getSpreadsheet($client, $spreadsheetId);
        $spreadsheetData = [];

        foreach ($spreadsheet->getSheets() as $sheet) {
            $spreadsheetData[$sheet->getProperties()->title] = $this->readSheetData($client, $sheet, $spreadsheetId);
        }

        return $spreadsheetData;
    }

    public function readSheetData(Google_Client $client, GoogleSheet $sheet, string $spreadsheetId): array
    {
        $sheetTitle = $sheet->getProperties()->title;
        $range = "'" . $sheetTitle . "'!A:ZZ";

        $sheetData = $this->getSheetService($client)
            ->spreadsheets_values
            ->get($spreadsheetId, $range);

        return ['range' => 'A:ZZ', 'data' => $sheetData->getValues()];
    }

    /**
     * Récupère le fichier Google Sheets depuis l'url donné, et initialise le
     * service Sheets distant.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetId L'id du fichier Google Sheets.
     * @return Spreadsheet Le spreadsheet correspondant à l'url de partage.
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function getSpreadsheet(Google_Client $client, string $spreadsheetId): Spreadsheet
    {
        $spreadsheet = $this->getSheetService($client)->spreadsheets->get($spreadsheetId);

        if (is_null($spreadsheet)) {
            throw new SpreadsheetNotFoundException("Sheet not found", $spreadsheetId);
        }

        return $spreadsheet;
    }

    public function getRootSpreadsheet(Google_Client $client, string $spreadsheetName): Spreadsheet
    {
        return $this->getSpreadsheet($client, $this->driveService->getRootItem($client, $spreadsheetName)->id);
    }

    public function getUserSpreadsheet(Google_Client $client, PatouneUser $patouneUser, string $spreadsheetName): Spreadsheet
    {
        return $this->getSpreadsheet($client, $this->driveService->getPupilFile($client, $patouneUser, $spreadsheetName)->id);
    }

    public function containsSheet(array $sheets, string $sheetName): bool
    {
        foreach ($sheets as $sheet) {
            if ($sheet->getProperties()->title === $sheetName) {
                return true;
            }
        }

        return false;
    }

    public function getSheet(array $sheets, string $sheetName): GoogleSheet
    {
        foreach ($sheets as $sheet) {
            if ($sheet->getProperties()->title === $sheetName) {
                return $sheet;
            }
        }

        throw new NullPointerException("Sheet not found", $sheetName);
    }

    public function getGreatestSheetId(array $sheets): int
    {
        $maxId = 0;

        foreach ($sheets as $sheet) {
            $sheetId = $sheet->getProperties()->sheetId;
            if ($sheetId > $maxId) {
                $maxId = $sheetId;
            }
        }

        return $maxId;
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
     * Crée de nouvelles feuilles dans un fichier Google Sheets.
     *
     * @param Google_Client $client Le client Google pour accéder aux Sheets.
     * @param Sheet[] $sheets Les nouvelles feuilles à créer.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function createSheets(Google_Client $client, array $sheets, int $startIndex = 0): void
    {
        $requests = [];

        foreach ($sheets as $sheet) {
            $startIndex++; // Assigner un ID unique à chaque feuille
            $requests[] = new SheetsRequest([
                'addSheet' => [
                    'properties' => [
                        'title' => $sheet->getName(),
                        'sheetId' => $startIndex,
                    ],
                ],
            ]);
        }

        $batchUpdateRequest = new BatchUpdateSpreadsheetRequest([
            'requests' => $requests,
        ]);

        $this->getSheetService($client)->spreadsheets->batchUpdate($sheets[0]->id, $batchUpdateRequest);
    }

    /**
     * Supprime la feuille par défaut d'un fichier Google Sheets.
     *
     * @param Google_Client $client Le client Google pour accéder aux Sheets.
     * @param DriveFile $spreadsheet Le fichier Google Sheets.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function deleteDefaultSheet(Google_Client $client, DriveFile $spreadsheet): void
    {
        $requests = [
            new SheetsRequest([
                'deleteSheet' => [
                    'sheetId' => 0, // L'ID de la feuille par défaut est 0
                ],
            ]),
        ];

        $batchUpdateRequest = new BatchUpdateSpreadsheetRequest([
            'requests' => $requests,
        ]);

        $this->getSheetService($client)->spreadsheets->batchUpdate($spreadsheet->id, $batchUpdateRequest);
    }

    public function deleteSheet(Google_Client $client, Spreadsheet $spreadsheet, GoogleSheet $sheet): void
    {
        $requests = [
            new SheetsRequest([
                'deleteSheet' => [
                    'sheetId' => $sheet->getProperties()->sheetId,
                ],
            ]),
        ];

        $batchUpdateRequest = new BatchUpdateSpreadsheetRequest([
            'requests' => $requests,
        ]);

        $this->getSheetService($client)->spreadsheets->batchUpdate($spreadsheet->getSpreadsheetId(), $batchUpdateRequest);
    }

    /**
     * Écrit les valeurs données à la range donnée dans le fichier Google Sheets
     * spécifié.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param Sheet $sheet Un objet représentant la feuille dans laquelle on
     *                     souhaite écrire.
     *
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function writeToRange(Google_Client $client, Sheet $sheet): void
    {
        $spreadsheet = $this->getSpreadsheet($client, $sheet->id);

        $body = new ValueRange([
            'values' => $sheet->data
        ]);

        // Ajout explicite du paramètre valueInputOption
        $params = [
            'valueInputOption' => 'USER_ENTERED'
        ];

        $this->getSheetService($client)->spreadsheets_values->update(
            $spreadsheet->getSpreadsheetId(),
            $sheet->range,
            $body,
            $params
        );
    }

    /**
     * Écrit les valeurs données dans les ranges données des fichiers Google
     * Sheets spécifiés.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param Sheet[] $sheets Un tableau contenant des objets représentant la
     *                        feuille dans laquelle on souhaite écrire.
     *
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand un des fichiers demandés n'est
     *                                      pas trouvé.
     */
    public function writeToRanges(Google_Client $client, array $sheets): void
    {
        foreach ($sheets as $sheet) {
            $this->writeToRange($client, $sheet);
        }
    }
}
