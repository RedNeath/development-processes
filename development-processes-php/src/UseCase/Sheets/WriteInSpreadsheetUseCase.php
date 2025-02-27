<?php

namespace App\UseCase\Sheets;

use App\Service\SpreadsheetsService;
use App\Service\GoogleAuthService;

class WriteInSpreadsheetUseCase
{
    public function __construct(
        private SpreadsheetsService $spreadsheetsService,
        private GoogleAuthService $googleAuthService,
    ) {}

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $spreadsheetUrl L'url de partage de la feuille Google Sheets.
     * @param string $sheetName Le nom de la feuille dans laquelle écrire les données.
     * @param string $range La range (forme excel) des données à écrire.
     * @param array $data Les données sous forme de tableau.
     * @param string $accessToken Le token d'accès pour justifier l'authentification.
     *
     * @return array Le nouveau token d'accès pour identifier l'utilisateur.
     */
    public function execute(string $spreadsheetUrl, string $sheetName, string $range, array $data, string $accessToken): void
    {
        $realRange = "'".$sheetName."'!".$range;
        $client = $this->googleAuthService->validateAccessToken($accessToken);

        $this->spreadsheetsService->writeToRange(
            $client,
            $spreadsheetUrl,
            $realRange,
            $data
        );
    }
}
