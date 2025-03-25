<?php

namespace App\UseCase\Sheets;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\DriveFiles\DriveFile;
use App\Service\DriveService;
use App\Service\GoogleAuthService;
use App\Service\SpreadsheetsService;
use Google\Exception;
use Google\Service\Sheets\Spreadsheet;

readonly class GetUserProgrammesSpreadsheetUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private DriveService      $driveService,
        private GoogleAuthService $googleAuthService,
    )
    {
    }

    
    public function execute(string $accessToken): DriveFile
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        return $this->driveService
            ->getPupilFile($client, $patouneUser, "programmes");
    }
}
