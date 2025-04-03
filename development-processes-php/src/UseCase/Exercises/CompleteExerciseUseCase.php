<?php

namespace App\UseCase\Exercises;

use App\Enum\ProgressionEnum;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsService;
use DateTime;
use DateTimeInterface;

readonly class CompleteExerciseUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken, string $exerciseName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        // Mise à jour dans le fichier des exercices
        $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");
        $userExerciseSheet = $this->spreadsheetsService->getSheet($userExercisesSpreadsheet->getSheets(), $exerciseName); // Va crash si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
        $exerciseData = $this->spreadsheetsService->readSheetData($client, $userExerciseSheet, $userExercisesSpreadsheet->getSpreadsheetId());
        $revisedExerciseSheet = new Sheet(
            $userExercisesSpreadsheet->getSpreadsheetId(),
            "'$exerciseName'!A1:B999",
            [
                [$exerciseData['data'][0][0], ProgressionEnum::COMPLETED],
                [$exerciseData['data'][1][0], $exerciseData['data'][1][1]],
                ["End date:", (new DateTime())->format(DateTimeInterface::ATOM)],
            ]
        );
        $this->spreadsheetsService->writeToRange($client, $revisedExerciseSheet);

        // Mise à jour dans le fichier des modules
        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $rootExerciseSheet = $this->spreadsheetsService->getSheet($rootExercisesSpreadsheet->getSheets(), $exerciseName);
        $rootExerciseData = $this->spreadsheetsService->readSheetData($client, $rootExerciseSheet, $rootExercisesSpreadsheet->getSpreadsheetId());
        $moduleName = $rootExerciseData['data'][1][1];

        $userModulesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "modules");
        $userModuleSheet = $this->spreadsheetsService->getSheet($userModulesSpreadsheet->getSheets(), $moduleName); // Va crash si le module n'est pas parmi ceux de l'utilisateur.
        $moduleData = $this->spreadsheetsService->readSheetData($client, $userModuleSheet, $userModulesSpreadsheet->getSpreadsheetId());
        $revisedModuleData = [];
        foreach ($moduleData['data'] as $exerciseData) {
            if ($exerciseData[0] === $exerciseName) {
                $revisedModuleData[] = [$exerciseData[0], ProgressionEnum::COMPLETED];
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
}
