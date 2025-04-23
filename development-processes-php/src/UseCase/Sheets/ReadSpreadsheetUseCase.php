<?php

namespace App\UseCase\Sheets;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use Google\Exception;

readonly class ReadSpreadsheetUseCase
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
     * @param string $accessToken Le token d'accès pour justifier l'authentification.
     *
     * @return array Le nouveau token d'accès pour identifier l'utilisateur.
     * @throws NullPointerException Si le refresh token pour le token donné n'a
     *  pas pu être trouvé dans la base de données (il faudra se reconnecter).
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function execute(string $spreadsheetUrl, string $accessToken): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        return $this->spreadsheetsService->readSpreadsheetData($client, $spreadsheetUrl);
    }
}