<?php

namespace App\UseCase\Exercises;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Exception;

readonly class CommentExerciseUseCase
{
    public function __construct(
        private AccessTokenRepository        $accessTokenRepository,
        private GoogleAuthServiceInterface   $googleAuthService,
        private SpreadsheetsServiceInterface $spreadsheetsService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     * @param string $exerciseName Le nom de l'exercice sur lequel l'utilisateur souhaite ajouter un commentaire.
     * @param array $commentsData Les informations du commentaire (author & comment).
     *
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws UninitialisedAppSpaceException Si le dossier de l'application n'a pas pu être trouvé dans le Drive.
     * @throws UninitialisedPupilSpaceException Si l'espace de l'élève n'est pas initialisé dans Google Drive.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws SpreadsheetNotFoundException Quand le fichier demandé n'est pas trouvé.
     * @throws \Google\Exception Si la configuration d'authentification est incorrecte.
     * @throws Exception Ne devrait jamais arriver.
     */
    public function execute(string $accessToken, string $exerciseName, array $commentsData): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $userExercisesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "exercises");
        $userExerciseSheet = $this->spreadsheetsService->getSheet($userExercisesSpreadsheet->getSheets(), $exerciseName); // Va crash si l'exercice n'est pas parmi ceux des modules de l'utilisateur.
        $userExerciseData = $this->spreadsheetsService->readSheetData($client, $userExerciseSheet, $userExercisesSpreadsheet->getSpreadsheetId());

        $commentedExerciseData = $userExerciseData['data'];
        $commentedExerciseData[] = [$commentsData['author'], $commentsData['comment']];
        $commentedExerciseSheet = new Sheet(
            $userExercisesSpreadsheet->getSpreadsheetId(),
            "'$exerciseName'!A1:B999",
            $commentedExerciseData
        );

        $this->spreadsheetsService->writeToRange($client, $commentedExerciseSheet);
    }
}
