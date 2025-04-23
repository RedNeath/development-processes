<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Service\DriveFiles\DriveFile;
use Google\Service\Exception;
use Google_Client;

interface DriveServiceInterface
{
    /**
     * Extrait l'identifiant du document Google Drive depuis son url de partage.
     *
     * @param string $url L'url vers le drive google.
     *
     * @return string L'id du drive.
     */
    public function extractDocumentId(string $url): string;

    /**
     * Génère le nom de dossier Drive pour le stagiaire donné.
     *
     * @param PatouneUser $pupil Le stagiaire.
     *
     * @return string Le nom de dossier (pas un chemin).
     */
    public function getPupilDirectoryName(PatouneUser $pupil): string;

    /**
     * Renvoie la liste des fichiers présents à la racine du dossier Drive
     * spécifié dans la configuration de l'application.
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     *
     * @return DriveFile[] La liste des fichiers à la racine du Drive de l'appli.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function listRootFiles(Google_Client $client): array;

    /**
     * Récupère l'élément racine dans Google Drive en fonction de son nom.
     *
     * @param Google_Client $client Le client Google utilisé pour effectuer les requêtes.
     * @param string $itemName Le nom de l'élément à récupérer.
     *
     * @return DriveFile L'objet représentant le fichier Drive correspondant.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws Exception Ne devrait pas être jeté.
     */
    public function getRootItem(Google_Client $client, string $itemName): DriveFile;

    /**
     * Récupère le dossier pupils dans les fichiers de l'application.
     *
     * @param Google_Client $client Le client Google pour accéder au Drive.
     *
     * @return DriveFile Le dossier trouvé.
     * @throws Exception Ne devrait jamais être levée.
     * @throws UninitialisedAppSpaceException Si le dossier n'a pas pu être trouvé.
     */
    public function getPupilsDirectory(Google_Client $client): DriveFile;

    /**
     * Récupère le répertoire du stagiaire dans Google Drive, en se basant sur
     * les informations de l'élève et le client Google.
     *
     * Cette méthode recherche dans le répertoire des élèves un sous-dossier
     * correspondant au répertoire assigné à un élève donné. Si le répertoire
     * n'existe pas, une exception est levée.
     *
     * @param Google_Client $client Le client Google authentifié pour effectuer
     *                              les requêtes Drive.
     * @param PatouneUser $pupil L'utilisateur représentant l'élève.
     *
     * @return DriveFile Les informations sur le répertoire de l'élève dans Google Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas
     *                                          initialisé dans Google Drive.
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a
     *                                        pas pu être trouvé dans le Drive.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function getPupilDirectory(Google_Client $client, PatouneUser $pupil): DriveFile;

    /**
     * Récupère un fichier spécifique depuis le répertoire Google Drive d'un
     * stagiaire.
     *
     * Cette méthode recherche et récupère un fichier par son nom dans le répertoire
     * Google Drive associé à un élève spécifique. Elle commence par obtenir l'ID
     * du répertoire de l'élève, puis effectue une requête pour trouver le fichier
     * par son nom.
     *
     * @param Google_Client $client Le client Google authentifié utilisé pour
     *                              accéder à l'API Drive.
     * @param PatouneUser $pupil L'entité représentant le stagiaire pour lequel
     *                           on souhaite récupérer le fichier.
     * @param string $fileName Le nom exact du fichier recherché dans le
     *                         répertoire de l'élève.
     *
     * @return DriveFile L'objet contenant les métadonnées du fichier trouvé.
     *
     * @throws SpreadsheetNotFoundException Si aucun fichier correspondant au nom
     *                                      spécifié n'est trouvé.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas
     *                                          initialisé dans Google Drive.
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a
     *                                        pas pu être trouvé dans le Drive.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function getPupilFile(Google_Client $client, PatouneUser $pupil, string $fileName): DriveFile;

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
    public function createSpreadsheet(Google_Client $client, string $parentDirectoryId, string $spreadsheetName): DriveFile;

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
    public function createDirectory(Google_Client $client, string $parentDirectoryId, string $directoryName): DriveFile;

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
    public function createPupilSpace(Google_Client $client, PatouneUser $pupil): void;
}
