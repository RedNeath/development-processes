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

readonly class ListSubscribedProgrammesUseCase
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
     *
     * @return array Un tableau contenant la liste des programmes auxquels l'utilisateur connecté est abonné.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Si aucun fichier correspondant au nom spécifié n'est trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function execute(string $accessToken): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $userProgrammesSheets = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes")->getSheets();
        $rootProgrammesSheets = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes")->getSheets();

        // Juste pour éviter les "Feuille 1" ...
        $matchingProgrammes = [];
        foreach ($userProgrammesSheets as $userProgrammeSheet) {
            if ($this->spreadsheetsService->containsSheet($rootProgrammesSheets, $userProgrammeSheet->getProperties()->getTitle())) {
                $matchingProgrammes[] = $userProgrammeSheet;
            }
        }

        return $matchingProgrammes;
    }
}
