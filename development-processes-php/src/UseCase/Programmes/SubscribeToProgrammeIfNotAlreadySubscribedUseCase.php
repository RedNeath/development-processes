<?php

namespace App\UseCase\Programmes;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\DriveFiles\DriveFile;
use App\Service\DriveService;
use App\Service\GoogleAuthService;
use App\Service\SpreadsheetsService;
use Google\Exception;
use Google\Service\Sheets\Spreadsheet;

readonly class SubscribeToProgrammeIfNotAlreadySubscribedUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService      $spreadsheetsService,
        private GoogleAuthService $googleAuthService,
    )
    {
    }

    
    public function execute(string $accessToken, DriveFile $programmesFile, string $subscribingProgrammeName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);

        $programmesSpreadsheet = $this->spreadsheetsService->getSpreadsheet($client, $programmesFile->id);
        
        if (!$this->spreadsheetsService->containsSheet($programmesSpreadsheet->getSheets(), $subscribingProgrammeName)) {

        }
    }
}
