<?php

namespace App\UseCase\Exercises;

use App\Enum\ProgressionEnum;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\SpreadsheetsService;
use DateTime;

readonly class GetExerciseDetailsUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken, string $exerciseName): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootExercisesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "exercises");
        $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");

        $rootExerciseSheet = $this->spreadsheetsService->getSheet($rootExercisesSpreadsheet->getSheets(), $exerciseName);
        $userExerciseSheet = $this->spreadsheetsService->getSheet($userExercisesSpreadsheet->getSheets(), $exerciseName); // Va crash si l'exercice n'est pas parmi ceux des modules de l'utilisateur.

        $rootExerciseData = $this->spreadsheetsService->readSheetData($client, $rootExerciseSheet, $rootExercisesSpreadsheet->getSpreadsheetId());
        $userExerciseData = $this->spreadsheetsService->readSheetData($client, $userExerciseSheet, $userExercisesSpreadsheet->getSpreadsheetId());

        return [
            'title' => $exerciseName,
            'description' => $rootExerciseData['data'][0][1],
            'parentModule' => $rootExerciseData['data'][1][1],
            'duration' => $rootExerciseData['data'][2][1],
            'resourceLink' => $rootExerciseData['data'][3][1],
            'progressState' => $userExerciseData['data'][0][1],
            'theoreticalStartDate' => trim($rootExerciseData['data'][4][1]) === "" ? null : new DateTime($rootExerciseData['data'][4][1]),
            'theoreticalEndDate' => trim($rootExerciseData['data'][5][1]) === "" ? null : new DateTime($rootExerciseData['data'][5][1]),
            'practicalStartDate' => ($userExerciseData['data'][0][1] === ProgressionEnum::YET_TO_BE_DONE || trim($userExerciseData['data'][1][1]) === "") ? null : new DateTime($userExerciseData['data'][1][1]),
            'practicalEndDate' => ($userExerciseData['data'][0][1] !== ProgressionEnum::COMPLETED || trim($userExerciseData['data'][2][1]) === "") ? null : new DateTime($userExerciseData['data'][2][1]),
            'type' => $rootExerciseData['data'][6][1],
        ];
    }
}
