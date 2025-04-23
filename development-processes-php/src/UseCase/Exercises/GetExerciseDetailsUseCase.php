<?php

namespace App\UseCase\Exercises;

use App\Enum\ProgressionEnum;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use App\Service\SpreadsheetsServiceInterface;
use DateMalformedStringException;
use DateTime;
use Google\Service\Exception;

readonly class GetExerciseDetailsUseCase
{
    public function __construct(
        private AccessTokenRepository        $accessTokenRepository,
        private SpreadsheetsServiceInterface $spreadsheetsService,
        private GoogleAuthServiceInterface   $googleAuthService,
    )
    {
    }


    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     * @param string $exerciseName Le nom de l'exercice pour lequel on souhaite récupérer les détails.
     *
     * @return array Un dictionnaire avec les informations sur l'exercice.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si l'élément spécifié n'existe pas dans l'espace racine.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws DateMalformedStringException
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais être jetée.
     */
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

        $commentsData = [];
        foreach ($userExerciseData['data'] as $i => $comment) {
            if ($i < 5) continue; // Les commentaires commencent à la ligne 6

            $commentsData[] = [
                'author' => $comment[0],
                'comment' => $comment[1],
            ];
        }

        return [
            'title' => $exerciseName,
            'description' => $rootExerciseData['data'][0][1],
            'parentModule' => $rootExerciseData['data'][1][1],
            'duration' => !array_key_exists(1, $rootExerciseData['data'][2]) ? "" : $rootExerciseData['data'][2][1],
            'resourceLink' => $rootExerciseData['data'][3][1],
            'progressState' => $userExerciseData['data'][0][1],
            'theoreticalStartDate' => !array_key_exists(1, $rootExerciseData['data'][4]) || trim($rootExerciseData['data'][4][1]) === "" ? null : new DateTime($rootExerciseData['data'][4][1]),
            'theoreticalEndDate' => !array_key_exists(1, $rootExerciseData['data'][5]) || trim($rootExerciseData['data'][5][1]) === "" ? null : new DateTime($rootExerciseData['data'][5][1]),
            'practicalStartDate' => ($userExerciseData['data'][0][1] === ProgressionEnum::YET_TO_BE_DONE->value || !array_key_exists(1, $userExerciseData['data'][1]) || trim($userExerciseData['data'][1][1]) === "") ? null : new DateTime($userExerciseData['data'][1][1]),
            'practicalEndDate' => ($userExerciseData['data'][0][1] !== ProgressionEnum::COMPLETED->value || !array_key_exists(1, $userExerciseData['data'][2]) || trim($userExerciseData['data'][2][1]) === "") ? null : new DateTime($userExerciseData['data'][2][1]),
            'type' => $rootExerciseData['data'][6][1],
            'comments' => $commentsData,
        ];
    }
}
