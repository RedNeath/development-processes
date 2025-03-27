<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Service\DriveFiles\DriveFile;
use Google\Service\Drive;
use Google\Service\Exception;
use Google_Client;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class DriveService
{
    private ?Drive $distantDriveService = null;

    public function __construct(
        private readonly ParameterBagInterface $parameters,
    )
    {
    }

    public function getDistantDriveService(Google_Client $client): Drive
    {
        if (null === $this->distantDriveService) {
            $this->distantDriveService = new Drive($client);
        }

        return $this->distantDriveService;
    }

    /**
     * Extrait l'identifiant du document Google Drive depuis son url de partage.
     *
     * @param string $url L'url vers le drive google.
     *
     * @return string L'id du drive.
     */
    public function extractDocumentId(string $url): string
    {
        preg_match('/\/([^\/?]+)\?/', $url, $matches);
        return $matches[1] ?? $url;
    }

    /**
     * Génère le nom de
     * @param PatouneUser $pupil
     * @return string
     */
    public function getPupilDirectoryName(PatouneUser $pupil): string
    {
        return "pupil-" . str_replace(" ", "-", $pupil->getName() . "-" . $pupil->getId());
    }

    /**
     * Renvoie la liste des fichiers présents à la racine du dossier Drive
     * spécifié dans la configuration de l'application.
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     *
     * @return DriveFile[] La liste des fichiers à la racine du Drive de l'appli.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function listRootFiles(Google_Client $client): array
    {
        $files = [];
        $rootId = $this->extractDocumentId(
            $this->parameters->get('google_data_root')
        );

        $rootDirectoryFiles = $this->getDistantDriveService($client)->files->listFiles(['q' => "'$rootId' in parents"]);
        foreach ($rootDirectoryFiles['files'] as $rootDirectoryFile) {
            $files[] = new DriveFile(
                $rootDirectoryFile['id'],
                $rootDirectoryFile['kind'],
                $rootDirectoryFile['mimeType'],
                $rootDirectoryFile['name'],
            );
        }

        return $files;
    }

    public function getRootItem(Google_Client $client, string $itemName): DriveFile
    {
        $rootId = $this->extractDocumentId(
            $this->parameters->get('google_data_root')
        );

        $matchingFiles = $this->getDistantDriveService($client)->files->listFiles(['q' => "'$rootId' in parents and name = '$itemName'"]);

        if (count($matchingFiles['files']) === 0) {
            throw new UninitialisedAppSpaceException("L'élément $itemName n'existe pas.");
        }

        return new DriveFile(
            $matchingFiles['files'][0]['id'],
            $matchingFiles['files'][0]['kind'],
            $matchingFiles['files'][0]['mimeType'],
            $matchingFiles['files'][0]['name'],
        );
    }

    /**
     * Récupère le dossier pupils dans les fichiers de l'application.
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     *
     * @return DriveFile Le dossier trouvé.
     * @throws Exception Ne devrait jamais être levée.
     * @throws UninitialisedAppSpaceException Si le dossier n'a pas pu être trouvé.
     */
    public function getPupilsDirectory(Google_Client $client): DriveFile
    {
        return $this->getRootItem($client, "pupils");
    }

    public function getPupilDirectory(Google_Client $client, PatouneUser $pupil): DriveFile
    {
        $pupilsDirectoryId = $this->getPupilsDirectory($client)->id;
        $pupilDirectoryName = $this->getPupilDirectoryName($pupil);

        $matchingFiles = $this->getDistantDriveService($client)->files
            ->listFiles(['q' => "'$pupilsDirectoryId' in parents and name = '$pupilDirectoryName'"]);

        if (count($matchingFiles['files']) === 0) {
            throw new UninitialisedPupilSpaceException("Le stagiaire n'a pas d'espace initialisé");
        }

        return new DriveFile(
            $matchingFiles['files'][0]['id'],
            $matchingFiles['files'][0]['kind'],
            $matchingFiles['files'][0]['mimeType'],
            $matchingFiles['files'][0]['name'],
        );
    }

    public function getPupilFile(Google_Client $client, PatouneUser $pupil, string $fileName): DriveFile
    {
        $pupilDirectoryId = $this->getPupilDirectory($client, $pupil)->id;

        $query = "'$pupilDirectoryId' in parents and name = '$fileName'";
        $matchingFiles = $this->getDistantDriveService($client)->files
            ->listFiles(['q' => $query]);

        if (count($matchingFiles['files']) === 0) {
            throw new SpreadsheetNotFoundException(
                "Le fichier de l'élève n'a pas pu être trouvé.",
                $query
            );
        }

        return new DriveFile(
            $matchingFiles['files'][0]['id'],
            $matchingFiles['files'][0]['kind'],
            $matchingFiles['files'][0]['mimeType'],
            $matchingFiles['files'][0]['name'],
        );
    }


    /**
     * Crée le fichier spreadheet dans le dossier Drive spécifié (par son ID).
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     * @param string $parentDirectoryId L'ID du répertoire parent.
     * @param string $spreadsheetName Le nom du fichier à créer.
     *
     * @return DriveFile Le fichier créé en cas de succès.
     * @throws Exception Si le fichier souhaité n'a pas pu être créé.
     */
    public function createSpreadsheet(Google_Client $client, string $parentDirectoryId, string $spreadsheetName): DriveFile
    {
        $distantFile = new Drive\DriveFile();
        $distantFile->setName($spreadsheetName);
        $distantFile->setMimeType("application/vnd.google-apps.spreadsheet");
        $distantFile->setParents([$parentDirectoryId]);

        $file = $this->getDistantDriveService($client)->files->create($distantFile);

        return new DriveFile($file['id'], $file['kind'], $file['mimeType'], $file['name']);
    }

    /**
     * Crée le dossier souhaité dans le dossier Drive spécifié (par son ID).
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     * @param string $parentDirectoryId L'ID du répertoire parent.
     * @param string $directoryName Le nom du dossier à créer.
     *
     * @return DriveFile Le dossier créé en cas de succès.
     * @throws Exception Si le fichier souhaité n'a pas pu être créé.
     */
    public function createDirectory(Google_Client $client, string $parentDirectoryId, string $directoryName): DriveFile
    {
        $distantFile = new Drive\DriveFile();
        $distantFile->setName($directoryName);
        $distantFile->setMimeType("application/vnd.google-apps.folder");
        $distantFile->setParents([$parentDirectoryId]);

        $file = $this->getDistantDriveService($client)->files->create($distantFile);

        return new DriveFile($file['id'], $file['kind'], $file['mimeType'], $file['name']);
    }

    /**
     * Crée l'espace personnalisé pour un stagiaire sur Google Drive.
     *
     * Cette méthode initialise le Google Drive via le client fourni, crée un répertoire
     * spécifique pour le stagiaire dans le répertoire général des stagiaires, et y ajoute trois
     * feuilles de calcul pour organiser les données du stagiaire (programmes, modules, exercices).
     *
     * @param Google_Client $client Le client Google utilisé pour interagir avec l'API Drive.
     * @param PatouneUser $pupil Le stagiaire pour lequel créer l'espace.
     *
     * @throws Exception Si le fichier souhaité n'a pas pu être créé.
     * @throws UninitialisedAppSpaceException Si le dossier des stagiaires n'a pas pu être trouvé.
     */
    public function createPupilSpace(Google_Client $client, PatouneUser $pupil): void
    {
        $this->initialiseDrive($client);

        $pupilsDirectory = $this->getPupilsDirectory($client);
        $pupilDirectory = $this->createDirectory($client, $pupilsDirectory->id, $this->getPupilDirectoryName($pupil));

        $this->createSpreadsheet($client, $pupilDirectory->id, "programmes");
        $this->createSpreadsheet($client, $pupilDirectory->id, "modules");
        $this->createSpreadsheet($client, $pupilDirectory->id, "exercises");
    }
}
