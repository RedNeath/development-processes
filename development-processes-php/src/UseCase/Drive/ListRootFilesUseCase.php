<?php

namespace App\UseCase\Drive;

use App\Service\DriveService;
use App\Service\GoogleAuthService;

readonly class ListRootFilesUseCase
{
    public function __construct(
        private DriveService      $driveService,
        private GoogleAuthService $googleAuthService
    )
    {
    }

    public function execute(string $accessToken)
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        return $this->driveService->listRootFiles($client);
    }
}
