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

readonly class GetProgrammeDetailsUseCase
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
     * @param string $programmeName Le nom du programme dont on souhaite obtenir les détails.
     *
     * @return array Un dictionnaire contenant les informations du module.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait pas être jetée.
     */
    public function execute(string $accessToken, string $programmeName): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootProgrammesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes");
        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");

        $rootProgrammeSheet = $this->spreadsheetsService->getSheet($rootProgrammesSpreadsheet->getSheets(), $programmeName);
        $userProgrammeSheet = $this->spreadsheetsService->getSheet($userProgrammesSpreadsheet->getSheets(), $programmeName); // Va crash si le module n'est pas parmi ceux des programmes de l'utilisateur.

        $rootProgrammeData = $this->spreadsheetsService->readSheetData($client, $rootProgrammeSheet, $rootProgrammesSpreadsheet->getSpreadsheetId());
        $userProgrammeData = $this->spreadsheetsService->readSheetData($client, $userProgrammeSheet, $userProgrammesSpreadsheet->getSpreadsheetId());

        $modulesData = [];
        foreach ($userProgrammeData['data'] as $moduleData) {
            $modulesData[] = [
                'name' => $moduleData[0]
            ];
        }

        return [
            'name' => $programmeName,
            'personInCharge' => $rootProgrammeData['data'][0][1],
            'modules' => $modulesData
        ];
    }
}
