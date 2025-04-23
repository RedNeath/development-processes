<?php

namespace App\UseCase\Programmes;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Exception;

readonly class UnsubscribeFromProgrammeIfSubscribedUseCase
{
    public function __construct(
        private AccessTokenRepository        $accessTokenRepository,
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private GoogleAuthServiceInterface   $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     * @param string $unsubscribingProgrammeName Le programme dont l'utilisateur connecté souhaite se désinscrire.
     *
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Si aucun fichier correspondant au nom spécifié n'est trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function execute(string $accessToken, string $unsubscribingProgrammeName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");
        if ($this->spreadsheetsService->containsSheet($userProgrammesSpreadsheet->getSheets(), $unsubscribingProgrammeName)) {
            $userProgrammeSheet = $this->spreadsheetsService->getSheet(
                $userProgrammesSpreadsheet->getSheets(),
                $unsubscribingProgrammeName
            );

            $this->spreadsheetsService->deleteSheet($client, $userProgrammesSpreadsheet, $userProgrammeSheet);

            // On va pas plus loin, ça permet de pouvoir récupérer la progression
            // de l'utilisateur si jamais il se réinscrit après coup.
        }
    }
}
