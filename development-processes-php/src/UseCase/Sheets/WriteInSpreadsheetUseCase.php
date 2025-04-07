<?php

namespace App\UseCase\Sheets;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Service\GoogleAuthServiceInterface;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsServiceInterface;
use Google\Exception;

readonly class WriteInSpreadsheetUseCase
{
    public function __construct(
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private GoogleAuthServiceInterface   $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $spreadsheetUrl L'url de partage de la feuille Google Sheets.
     * @param string $sheetName Le nom de la feuille dans laquelle écrire les données.
     * @param string $range La range (forme excel) des données à écrire.
     * @param array $data Les données sous forme de tableau.
     * @param string $accessToken Le token d'accès pour justifier l'authentification.
     *
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function execute(string $spreadsheetUrl, string $sheetName, string $range, array $data, string $accessToken): void
    {
        $sheet = new Sheet(
            $this->spreadsheetsService->extractSpreadsheetId($spreadsheetUrl),
            "'" . $sheetName . "'!" . $range,
            $data
        );
        $client = $this->googleAuthService->validateAccessToken($accessToken);

        $this->spreadsheetsService->writeToRange($client, $sheet);
    }
}
