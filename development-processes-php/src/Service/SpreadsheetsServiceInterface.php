<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Service\DriveFiles\DriveFile;
use App\Service\Spreadsheets\Sheet;
use Google\Service\Exception;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google\Service\Sheets\Spreadsheet;
use Google_Client;

interface SpreadsheetsServiceInterface
{
    /**
     * Lit les données d'un fichier Google Sheet à l'url donnée.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetUrl L'url de partage du fichier Google Sheets.
     *
     * @return array La feuille sous forme de tableau à 3 dimensions. La première
     * concerne la feuille du fichier, la deuxième la ligne de la feuille et la
     * troisième concerne la colonne.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws Exception Ne devrait jamais arriver.
     */
    public function readSpreadsheetData(Google_Client $client, string $spreadsheetUrl): array;

    /**
     * Lit les données d'une feuille spécifique dans un fichier Google Sheets.
     *
     * @param Google_Client $client Le client Google pour accéder aux Sheets.
     * @param GoogleSheet $sheet La feuille de calcul à lire.
     * @param string $spreadsheetId L'identifiant du fichier de feuille Google.
     *
     * @return array Un tableau contenant les données de la feuille et la plage de cellules.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function readSheetData(Google_Client $client, GoogleSheet $sheet, string $spreadsheetId): array;

    /**
     * Récupère le fichier Google Sheets depuis l'url donné, et initialise le
     * service Sheets distant.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param string $spreadsheetId L'id du fichier Google Sheets.
     * @return Spreadsheet Le spreadsheet correspondant à l'url de partage.
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function getSpreadsheet(Google_Client $client, string $spreadsheetId): Spreadsheet;

    /**
     * Récupère le fichier Google Spreadsheet au nom donné depuis le répertoire
     * racine.
     *
     * @param Google_Client $client Le client Google pour accéder aux services Google.
     * @param string $spreadsheetName Le nom du fichier Spreadsheet à rechercher.
     *
     * @return Spreadsheet Le fichier Spreadsheet récupéré.
     *
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws Exception Ne devrait pas être jeté.
     */
    public function getRootSpreadsheet(Google_Client $client, string $spreadsheetName): Spreadsheet;

    /**
     * Récupère le tableur Google Sheets spécifique à un utilisateur.
     *
     * @param Google_Client $client Le client Google authentifié pour accéder aux API.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel récupérer le tableur.
     * @param string $spreadsheetName Le nom du fichier Spreadsheet à rechercher.
     *
     * @return Spreadsheet Le fichier Spreadsheet récupéré.
     *
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Si aucun fichier correspondant au nom spécifié n'est trouvé.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function getUserSpreadsheet(Google_Client $client, PatouneUser $patouneUser, string $spreadsheetName): Spreadsheet;

    /**
     * Vérifie si une feuille avec le nom spécifié existe dans la liste des feuilles.
     *
     * @param array $sheets La liste des objets représentant les feuilles disponibles.
     * @param string $sheetName Le nom de la feuille recherchée.
     *
     * @return bool `true` si une feuille portant le nom spécifié est trouvée, `false` sinon.
     */
    public function containsSheet(array $sheets, string $sheetName): bool;

    /**
     * Récupère une feuille dans un fichier Google Sheets.
     *
     * @param array $sheets Liste des feuilles disponibles.
     * @param string $sheetName Le nom de la feuille à rechercher.
     *
     * @return GoogleSheet La feuille correspondant au nom spécifié.
     *
     * @throws NullPointerException Si aucune feuille correspondant au nom spécifié n'est trouvé.
     */
    public function getSheet(array $sheets, string $sheetName): GoogleSheet;

    /**
     * Obtient l'identifiant de la feuille ayant le plus grand ID dans un tableau
     * de feuilles.
     *
     * @param array $sheets Liste des objets représentant des feuilles.
     *
     * @return int L'ID le plus élevé parmi les feuilles fournies.
     */
    public function getGreatestSheetId(array $sheets): int;

    /**
     * Extrait l'identifiant du fichier Google Sheets depuis son url de partage.
     *
     * @param string $url L'url vers le spreadsheet google sheet.
     *
     * @return string L'id du spreadsheet.
     */
    public function extractSpreadsheetId(string $url): string;

    /**
     * Crée de nouvelles feuilles dans un fichier Google Sheets.
     *
     * @param Google_Client $client Le client Google pour accéder aux Sheets.
     * @param Sheet[] $sheets Les nouvelles feuilles à créer.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function createSheets(Google_Client $client, array $sheets, int $startIndex = 0): void;

    /**
     * Supprime la feuille par défaut d'un fichier Google Sheets.
     *
     * @param Google_Client $client Le client Google pour accéder aux Sheets.
     * @param DriveFile $spreadsheet Le fichier Google Sheets.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function deleteDefaultSheet(Google_Client $client, DriveFile $spreadsheet): void;

    /**
     * Supprime une feuille spécifique d'un tableur Google Sheets.
     *
     * @param Google_Client $client Le client Google authentifié pour accéder aux API.
     * @param Spreadsheet $spreadsheet Le tableur contenant la feuille à supprimer.
     * @param GoogleSheet $sheet La feuille à supprimer dans le tableur.
     *
     * @throws Exception Ne devrait jamais arriver.
     */
    public function deleteSheet(Google_Client $client, Spreadsheet $spreadsheet, GoogleSheet $sheet): void;

    /**
     * Écrit les valeurs données à la range donnée dans le fichier Google Sheets
     * spécifié.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param Sheet $sheet Un objet représentant la feuille dans laquelle on
     *                     souhaite écrire.
     *
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     */
    public function writeToRange(Google_Client $client, Sheet $sheet): void;

    /**
     * Écrit les valeurs données dans les ranges données des fichiers Google
     * Sheets spécifiés.
     *
     * @param Google_Client $client Le client Google pour accéder au fichier.
     * @param Sheet[] $sheets Un tableau contenant des objets représentant la
     *                        feuille dans laquelle on souhaite écrire.
     *
     * @throws Exception Ne devrait jamais arriver.
     * @throws SpreadsheetNotFoundException Quand un des fichiers demandés n'est
     *                                      pas trouvé.
     */
    public function writeToRanges(Google_Client $client, array $sheets): void;
}
