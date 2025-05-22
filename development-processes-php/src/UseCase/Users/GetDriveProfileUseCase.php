<?php

namespace App\UseCase\Users;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Exception;

readonly class GetDriveProfileUseCase
{
    public function __construct(
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private GoogleAuthServiceInterface   $googleAuthService,
    )
    {
    }

    /**
     * xécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     * @param string $profileName Le nom du profil du formateur.
     *
     * @return array Les informations de profil du formateur.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais être jetée.
     */
    public function execute(string $accessToken, string $profileName): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);

        $profilesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "profiles");
        $profilesSheet = $this->spreadsheetsService->getSheet($profilesSpreadsheet->getSheets(), $profileName);

        $profileData = $this->spreadsheetsService->readSheetData($client, $profilesSheet, $profilesSpreadsheet->getSpreadsheetId());

        $links = [];
        foreach ($profileData['data'] as $i => $link) {
            if ($i < 9) continue; // Les liens commencent à la ligne 10.

            $links[] = [
                'name' => $link[0],
                'uri' => $link[1],
            ];
        }

        return [
            'names' => $profileData['data'][0][1],
            'position' => $profileData['data'][1][1],
            'email' => $profileData['data'][2][1],
            'phoneNumber' => $profileData['data'][3][1],
            'profilePictureUri' => $profileData['data'][4][1],
            'websiteUri' => !array_key_exists(1, $profileData['data'][5]) ? null : $profileData['data'][5][1],
            'biography' => $profileData['data'][6][1],
            'links' => $links,
            'isThirdPartyProfile' => true,
        ];
    }
}