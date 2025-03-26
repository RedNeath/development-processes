<?php

namespace App\UseCase\Programmes;

use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\ProgressionService;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsService;

readonly class SubscribeToProgrammeIfNotAlreadySubscribedUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private ProgressionService    $progressionService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken, string $subscribingProgrammeName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootProgrammesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes");
        $rootProgrammeSheet = $this->spreadsheetsService->getSheet(
            $rootProgrammesSpreadsheet->getSheets(),
            $subscribingProgrammeName
        );

        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");
        if (!$this->spreadsheetsService->containsSheet($userProgrammesSpreadsheet->getSheets(), $subscribingProgrammeName)) {
            $userProgrammeSheet = new Sheet(
                $userProgrammesSpreadsheet->getSpreadsheetId(),
                "'$subscribingProgrammeName'!A1:B999",
                []
            );

            $this->spreadsheetsService->createSheets(
                $client,
                [$userProgrammeSheet],
                $this->spreadsheetsService->getGreatestSheetId($userProgrammesSpreadsheet->getSheets())
            );

            $this->progressionService->copyProgrammeModulesWithProgression(
                $client,
                $patouneUser,
                $rootProgrammeSheet,
                $rootProgrammesSpreadsheet->getSpreadsheetId(),
                $userProgrammeSheet
            );
        }
    }
}
