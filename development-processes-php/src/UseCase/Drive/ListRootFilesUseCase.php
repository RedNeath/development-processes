<?php

namespace App\UseCase\Drive;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Service\DriveFiles\DriveFile;
use App\Service\DriveServiceInterface;
use App\Service\GoogleAuthServiceInterface;
use Google\Exception;

readonly class ListRootFilesUseCase
{
    public function __construct(
        private DriveServiceInterface      $driveService,
        private GoogleAuthServiceInterface $googleAuthService
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * Retourne la liste des fichiers à la racine du dossier Drive de l'application
     *
     * @param string $accessToken Le token d'authentification aux services Google
     *
     * @return DriveFile[] Les fichiers à la racine du dossier Drive, sous forme
     *                     de tableau.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws \Google\Service\Exception Ne devrait jamais être levée.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     */
    public function execute(string $accessToken): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        return $this->driveService->listRootFiles($client);
    }
}
