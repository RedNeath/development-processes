<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Entity\Trophy;
use App\Enum\ProgressionEnum;
use App\Enum\TrophyTypeEnum;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\TrophyRepository;
use App\Service\Spreadsheets\Sheet;
use DateTime;
use DateTimeInterface;
use Google\Service\Exception;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google_Client;

readonly class ProgressionService implements ProgressionServiceInterface
{
    public function __construct(
        private TrophyRepository             $trophyRepository,
        private SpreadsheetsServiceInterface $spreadsheetsService,
    )
    {
    }

    /**
     * Copie les modules de programme avec leurs exercices et statuts de progression
     * dans le tableur d'un utilisateur.
     *
     * Cette fonction parcourt chaque module dans la feuille de programme donnée,
     * en effectuant les étapes suivantes pour chaque module :
     * 1. Crée une feuille pour le module dans le fichier "modules" si elle
     *    n'existe pas déjà.
     * 2. Copie les exercices du module et leur statut de progression associé
     *    ("Yet to be done") dans le fichier "modules".
     * 3. Copie le module dans la feuille de programme de l'utilisateur avec le
     *    statut de progression défini sur "Yet to be done".
     *
     * La fonction s'assure que les feuilles de module sont créées et mises à
     * jour uniquement si elles n'existent pas déjà. Elle met également à jour
     * la feuille de programme de l'utilisateur pour refléter le nouveau module
     * et son statut de progression initial.
     *
     * @param Google_Client $client Le client Google utilisé pour les interactions
     *                              avec l'API.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel les modules de
     *                                 programme sont copiés.
     * @param GoogleSheet $programmeSheet La feuille contenant la liste des
     *                                    modules de programme.
     * @param string $programmesSpreadsheetId L'identifiant du tableur des programmes.
     * @param Sheet $userProgrammeSheet La feuille de programme de l'utilisateur
     *                                  où les modules seront copiés.
     *
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws NullPointerException La feuille cherchée n'a pas été trouvée dans le fichier.
     * @throws Exception Ne devrait jamais arriver.
     */
    public function copyProgrammeModulesWithProgression(Google_Client $client, PatouneUser $patouneUser, GoogleSheet $programmeSheet, string $programmesSpreadsheetId, Sheet $userProgrammeSheet): void
    {
        $rootModulesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "modules");
        $modules = $this->spreadsheetsService->readSheetData($client, $programmeSheet, $programmesSpreadsheetId);

        foreach ($modules['data'] as $index => $module) {
            if ($index < 3) continue; // La liste des modules commence ligne 4.

            $moduleSheet = $this->spreadsheetsService->getSheet($rootModulesSpreadsheet->getSheets(), $module[0]);
            $userModulesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "modules");

            if (!$this->spreadsheetsService->containsSheet($userModulesSpreadsheet->getSheets(), $module[0])) {
                $userModuleSheet = new Sheet(
                    $userModulesSpreadsheet->spreadsheetId,
                    "'$module[0]'!A1:B999",
                    []
                );

                $this->spreadsheetsService->createSheets(
                    $client,
                    [$userModuleSheet],
                    $this->spreadsheetsService->getGreatestSheetId($userModulesSpreadsheet->getSheets())
                );

                $this->copyModuleExercisesWithProgression($client, $patouneUser, $moduleSheet, $rootModulesSpreadsheet->getSpreadsheetId(), $userModuleSheet);
            }

            $sheetName = $userProgrammeSheet->getName();
            $userProgrammeSheet->range = "'$sheetName'!A1:B999";
            $userProgrammeSheet->data[] = ["$module[0]", ProgressionEnum::YET_TO_BE_DONE];
            $this->spreadsheetsService->writeToRange($client, $userProgrammeSheet);
        }
    }

    /**
     * Copie les exercices d'un module avec leur statut de progression dans la
     * feuille de module d'un utilisateur.
     *
     * Cette fonction parcourt chaque exercice du module spécifié et effectue
     * les opérations suivantes :
     * 1. Crée une feuille pour chaque exercice dans le tableur "exercises" de
     *    l'utilisateur (si elle n'existe pas déjà).
     * 2. Ajoute le statut de progression initial ("Yet to be done") dans la
     *    feuille de l'exercice.
     * 3. Copie l'exercice dans la feuille du module de l'utilisateur avec le
     *    statut de progression "Yet to be done".
     *
     * @param Google_Client $client Le client Google utilisé pour les interactions
     *                              avec l'API.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel les exercices
     *                                 sont copiés.
     * @param GoogleSheet $moduleSheet La feuille contenant la liste des exercices
     *                                 du module.
     * @param string $modulesSpreadsheetId L'identifiant du tableur des modules.
     * @param Sheet $userModuleSheet La feuille de module de l'utilisateur où
     *                               les exercices seront copiés avec leur progression.
     *
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws Exception Ne devrait jamais arriver.
     */
    public function copyModuleExercisesWithProgression(Google_Client $client, PatouneUser $patouneUser, GoogleSheet $moduleSheet, string $modulesSpreadsheetId, Sheet $userModuleSheet): void
    {
        $exercises = $this->spreadsheetsService->readSheetData($client, $moduleSheet, $modulesSpreadsheetId);

        foreach ($exercises['data'] as $index => $exercise) {
            if ($index < 3) continue; // La liste des exercices commence ligne 4.

            $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");

            if (!$this->spreadsheetsService->containsSheet($userExercisesSpreadsheet->getSheets(), $exercise[0])) {
                $sheet = new Sheet(
                    $userExercisesSpreadsheet->spreadsheetId,
                    "'$exercise[0]'!A1:B999",
                    [
                        ["Status:", ProgressionEnum::YET_TO_BE_DONE],
                        [],
                        [],
                        [],
                        ["Author:", "Comment:"]
                    ]
                );

                $this->spreadsheetsService->createSheets(
                    $client,
                    [$sheet],
                    $this->spreadsheetsService->getGreatestSheetId($userExercisesSpreadsheet->getSheets())
                );

                $this->spreadsheetsService->writeToRange($client, $sheet);
            }

            $sheetName = $userModuleSheet->getName();
            $userModuleSheet->range = "'$sheetName'!A1:B999";
            $userModuleSheet->data[] = ["$exercise[0]", ProgressionEnum::YET_TO_BE_DONE];
            $this->spreadsheetsService->writeToRange($client, $userModuleSheet);
        }
    }

    /**
     * Met à jour le statut d'un exercice comme étant complété dans le tableur de l'utilisateur.
     *
     * Cette fonction récupère la feuille d'exercice spécifique pour l'utilisateur,
     * puis met à jour son statut à "Completed" et ajoute la date de fin de l'exercice.
     *
     * Si l'exercice est un défi, il sera aussi ajouté à la liste des trophées de l'utilisateur
     * à l'issue de l'appel à cette fonction.
     *
     * @param Google_Client $client Le client Google utilisé pour les interactions avec l'API.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel mettre à jour l'exercice.
     * @param string $exerciseName Le nom de l'exercice à marquer comme complété.
     *
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws NullPointerException Si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
     * @throws Exception En cas d'erreur lors de l'interaction avec l'API Google Sheets.
     */
    public function markExerciseAsCompleted(Google_Client $client, PatouneUser $patouneUser, string $exerciseName): void
    {
        $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");
        $userExerciseSheet = $this->spreadsheetsService->getSheet($userExercisesSpreadsheet->getSheets(), $exerciseName); // Va crash si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
        $exerciseData = $this->spreadsheetsService->readSheetData($client, $userExerciseSheet, $userExercisesSpreadsheet->getSpreadsheetId());

        $revisedExerciseData = $exerciseData['data'];
        $revisedExerciseData[0][1] = ProgressionEnum::COMPLETED;
        $revisedExerciseData[2] = ["End date:", (new DateTime())->format(DateTimeInterface::ATOM)];
        $revisedExerciseSheet = new Sheet(
            $userExercisesSpreadsheet->getSpreadsheetId(),
            "'$exerciseName'!A1:B999",
            $revisedExerciseData
        );
        $this->spreadsheetsService->writeToRange($client, $revisedExerciseSheet);

        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $rootExerciseSheet = $this->spreadsheetsService->getSheet($rootExercisesSpreadsheet->getSheets(), $exerciseName);
        $rootExerciseData = $this->spreadsheetsService->readSheetData($client, $rootExerciseSheet, $rootExercisesSpreadsheet->getSpreadsheetId());
        $moduleName = $rootExerciseData['data'][1][1];
        $this->changeModuleExerciseState($client, $patouneUser, $moduleName, $exerciseName, ProgressionEnum::COMPLETED);
        $this->addChallengeTrophy($client, $patouneUser, $exerciseName);
    }


    /**
     * Met à jour l'état d'un exercice spécifique pour un utilisateur, définissant
     * son statut sur "In Progress" et enregistrant la date de début.
     *
     * @param Google_Client $client Le client Google permettant les interactions avec
     *                              l'API Google.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel l'exercice est
     *                                 marqué comme "In Progress".
     * @param string $exerciseName Le nom de l'exercice à marquer comme "In Progress".
     *
     *
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws NullPointerException Si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
     * @throws Exception En cas d'erreur lors de l'interaction avec l'API Google Sheets.
     */
    public function markExerciseAsInProgress(Google_Client $client, PatouneUser $patouneUser, string $exerciseName): void
    {
        $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");
        $userExerciseSheet = $this->spreadsheetsService->getSheet($userExercisesSpreadsheet->getSheets(), $exerciseName); // Va crash si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
        $exerciseData = $this->spreadsheetsService->readSheetData($client, $userExerciseSheet, $userExercisesSpreadsheet->getSpreadsheetId());

        $revisedExerciseData = $exerciseData['data'];
        $revisedExerciseData[0][1] = ProgressionEnum::IN_PROGRESS;
        $revisedExerciseData[1] = ["Start date:", (new DateTime())->format(DateTimeInterface::ATOM)];
        $revisedExerciseSheet = new Sheet(
            $userExercisesSpreadsheet->getSpreadsheetId(),
            "'$exerciseName'!A1:B999",
            $revisedExerciseData
        );
        $this->spreadsheetsService->writeToRange($client, $revisedExerciseSheet);

        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $rootExerciseSheet = $this->spreadsheetsService->getSheet($rootExercisesSpreadsheet->getSheets(), $exerciseName);
        $rootExerciseData = $this->spreadsheetsService->readSheetData($client, $rootExerciseSheet, $rootExercisesSpreadsheet->getSpreadsheetId());
        $moduleName = $rootExerciseData['data'][1][1];
        $this->changeModuleExerciseState($client, $patouneUser, $moduleName, $exerciseName, ProgressionEnum::IN_PROGRESS);
    }

    /**
     * Change l'état d'un exercice spécifique dans un module pour un utilisateur donné.
     *
     * L'opération échoue si la feuille de module spécifiée ou l'exercice cible
     * n'existent pas. Elle met à jour uniquement l'exercice spécifié sans altérer
     * les autres données du module.
     *
     * @param Google_Client $client Le client Google utilisé pour les interactions
     *                              avec l'API.
     * @param PatouneUser $patouneUser L'utilisateur pour lequel l'état de progression
     *                                 d'un exercice doit être modifié.
     * @param string $moduleName Le nom du module contenant l'exercice cible.
     * @param string $exerciseName Le nom de l'exercice dont l'état sera modifié.
     * @param ProgressionEnum $state Le nouvel état de progression à appliquer
     *                               à l'exercice.
     *
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws NullPointerException La feuille ou l'exercice spécifié n'a pas été trouvé.
     * @throws Exception Ne devrait jamais être levée.
     */
    public function changeModuleExerciseState(Google_Client $client, PatouneUser $patouneUser, string $moduleName, string $exerciseName, ProgressionEnum $state): void
    {
        $userModulesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "modules");
        $userModuleSheet = $this->spreadsheetsService->getSheet($userModulesSpreadsheet->getSheets(), $moduleName); // Va crash si le module n'est pas parmi ceux de l'utilisateur.
        $moduleData = $this->spreadsheetsService->readSheetData($client, $userModuleSheet, $userModulesSpreadsheet->getSpreadsheetId());
        $revisedModuleData = [];
        foreach ($moduleData['data'] as $exerciseData) {
            if ($exerciseData[0] === $exerciseName) {
                $revisedModuleData[] = [$exerciseData[0], $state->value];
            } else {
                $revisedModuleData[] = $exerciseData;
            }
        }
        $revisedModuleSheet = new Sheet(
            $userModulesSpreadsheet->getSpreadsheetId(),
            "'$moduleName'!A1:B999",
            $revisedModuleData
        );
        $this->spreadsheetsService->writeToRange($client, $revisedModuleSheet);
    }

    /**
     * Rajoute une entrée pour l'exercice dans la table des trophées s'il s'agit d'un défi.
     *
     * @param Google_Client $client Le client Google.
     * @param PatouneUser $patouneUser L'utilisateur qui recevra le trophée.
     * @param string $exerciseName Le nom de l'exercice concerné
     *
     * @throws Exception Ne devrait pas être jeté.
     * @throws NullPointerException Si aucune feuille correspondant au nom spécifié n'est trouvé.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     */
    private function addChallengeTrophy(Google_Client $client, PatouneUser $patouneUser, string $exerciseName): void
    {
        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $rootExerciseSheet = $this->spreadsheetsService->getSheet($rootExercisesSpreadsheet->getSheets(), $exerciseName);
        $exerciseData = $this->spreadsheetsService->readSheetData($client, $rootExerciseSheet, $rootExercisesSpreadsheet->getSpreadsheetId());

        if ($exerciseData['data'][6][1] !== TrophyTypeEnum::CHALLENGE->value) {
            return;
        }

        $trophy = new Trophy();
        $trophy->setName($exerciseName);
        $trophy->setEarningDate(new DateTime());
        $trophy->setType(TrophyTypeEnum::CHALLENGE->value);
        $trophy->setPatouneUser($patouneUser);

        $this->trophyRepository->save($trophy);
    }
}
