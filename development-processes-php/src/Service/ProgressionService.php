<?php

namespace App\Service;

use App\Entity\PatouneUser;
use App\Enum\ProgressionEnum;
use App\Service\Spreadsheets\Sheet;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google_Client;

readonly class ProgressionService
{
    public function __construct(
        private SpreadsheetsService $spreadsheetsService,
    )
    {
    }

    public function copyProgrammeModulesWithProgression(Google_Client $client, PatouneUser $patouneUser, GoogleSheet $programmeSheet, string $programmesSpreadsheetId, Sheet $userProgrammeSheet): void
    {
        // Pour chaque module du programme :
        // 1. Créer une feuille pour le module dans le fichier des modules (si
        //    existe pas déjà).
        // 2. Copier les exercices du module et leur progression ("Yet to be done")
        //    dans le fichier modules.
        // 3. Copier le module dans la feuille du programme avec la progression
        //    "Yet to be done".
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

    public function copyModuleExercisesWithProgression(Google_Client $client, PatouneUser $patouneUser, GoogleSheet $moduleSheet, string $modulesSpreadsheetId, Sheet $userModuleSheet): void
    {
        // Pour chaque exercice du module :
        // 1. Créer une feuille pour l'exercice dans le fichier des exercices
        //    (si existe pas déjà).
        // 2. Ajouter la progression de l'exercice dans sa feuille ("Yet to be done").
        // 3. Copier l'exercice dans la feuille du module avec la progression
        //    "Yet to be done".
        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $exercises = $this->spreadsheetsService->readSheetData($client, $moduleSheet, $modulesSpreadsheetId);

        foreach ($exercises['data'] as $index => $exercise) {
            if ($index < 3) continue; // La liste des exercices commence ligne 4.

            $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");

            if (!$this->spreadsheetsService->containsSheet($userExercisesSpreadsheet->getSheets(), $exercise[0])) {
                $sheet = new Sheet(
                    $userExercisesSpreadsheet->spreadsheetId,
                    "'$exercise[0]'!A1:B999",
                    [["Status:", ProgressionEnum::YET_TO_BE_DONE]]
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
}