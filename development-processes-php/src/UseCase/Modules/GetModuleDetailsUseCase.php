<?php

namespace App\UseCase\Modules;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Exception;

readonly class GetModuleDetailsUseCase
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
     * @param string $moduleName Le nom du module dont on souhaite obtenir les détails.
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
    public function execute(string $accessToken, string $moduleName): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootModulesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "modules");
        $userModulesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "modules");

        $rootModuleSheet = $this->spreadsheetsService->getSheet($rootModulesSpreadsheet->getSheets(), $moduleName);
        $userModuleSheet = $this->spreadsheetsService->getSheet($userModulesSpreadsheet->getSheets(), $moduleName); // Va crash si le module n'est pas parmi ceux des programmes de l'utilisateur.

        $rootModuleData = $this->spreadsheetsService->readSheetData($client, $rootModuleSheet, $rootModulesSpreadsheet->getSpreadsheetId());
        $userModuleData = $this->spreadsheetsService->readSheetData($client, $userModuleSheet, $userModulesSpreadsheet->getSpreadsheetId());

        $exercisesData = [];
        foreach ($userModuleData['data'] as $exerciseData) {
            $exercisesData[] = [
                'name' => $exerciseData[0],
                'progressState' => $exerciseData[1],
            ];
        }

        return [
            'name' => $moduleName,
            'image' => $rootModuleData['data'][0][1],
            'exercises' => $exercisesData
        ];
    }
}
