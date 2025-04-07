<?php

namespace App\UseCase\Programmes;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use App\Service\ProgressionServiceInterface;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Exception;

readonly class SubscribeToProgrammeIfNotAlreadySubscribedUseCase
{
    public function __construct(
        private AccessTokenRepository        $accessTokenRepository,
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private ProgressionServiceInterface  $progressionService,
        private GoogleAuthServiceInterface   $googleAuthService,
    )
    {
    }


    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     * @param string $subscribingProgrammeName Le programme auquel souscrire l'utilisateur connecté.
     *
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Si aucun fichier correspondant au nom spécifié n'est trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function execute(string $accessToken, string $subscribingProgrammeName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootProgrammesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes");
        $rootProgrammeSheet = $this->spreadsheetsService->getSheet(
            $rootProgrammesSpreadsheet->getSheets(),
            $subscribingProgrammeName
        );

        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");
        if (!$this->spreadsheetsService->containsSheet($userProgrammesSpreadsheet->getSheets(), $subscribingProgrammeName)) {
            $userProgrammeSheet = new Sheet(
                $userProgrammesSpreadsheet->getSpreadsheetId(),
                "'$subscribingProgrammeName'!A1:B999",
                []
            );

            $this->spreadsheetsService->createSheets(
                $client,
                [$userProgrammeSheet],
                $this->spreadsheetsService->getGreatestSheetId($userProgrammesSpreadsheet->getSheets())
            );

            $this->progressionService->copyProgrammeModulesWithProgression(
                $client,
                $patouneUser,
                $rootProgrammeSheet,
                $rootProgrammesSpreadsheet->getSpreadsheetId(),
                $userProgrammeSheet
            );
        }
    }
}
