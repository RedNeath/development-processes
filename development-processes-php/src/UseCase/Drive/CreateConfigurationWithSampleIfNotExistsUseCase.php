<?php

namespace App\UseCase\Drive;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Service\DriveFiles\DriveFile;
use App\Service\DriveServiceInterface;
use App\Service\FileServiceInterface;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use Google\Exception;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

readonly class CreateConfigurationWithSampleIfNotExistsUseCase
{
    public function __construct(
        private DriveServiceInterface        $driveService,
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private GoogleAuthServiceInterface   $googleAuthService,
        private ParameterBagInterface        $parameters,
        private FileServiceInterface         $fileService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès Google.
     * @param DriveFile[] $rootFiles Les fichiers à la racine du drive de l'appli.
     *
     * @throws Exception Si la configuration d'authentification est incorrecte
     *                   ou si la création du fichier a échoué, le cas échéant.
     * @throws \Google\Service\Exception Ne devrait jamais être levée.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function execute(string $accessToken, array $rootFiles): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $rootId = $this->driveService->extractDocumentId($this->parameters->get('google_data_root'));

        if ($this->fileService->fileExists(
            $rootFiles,
            "configuration",
            "application/vnd.google-apps.spreadsheet",
        )) {
            return;
        }


        // Le fichier des programmes n'existe pas, on le crée.
        $spreadsheet = $this->driveService->createSpreadsheet($client, $rootId, "configuration");

        // Puis on y met nos données
        $sampleData = $this->fileService->getSampleDataWithId("configuration", $spreadsheet->id);
        $this->spreadsheetsService->createSheets($client, $sampleData);
        $this->spreadsheetsService->writeToRanges($client, $sampleData);
        $this->spreadsheetsService->deleteDefaultSheet($client, $spreadsheet);
    }
}