<?php

namespace App\UseCase\Drive;

use App\Repository\Authentication\AccessTokenRepository;
use App\Service\DriveService;
use App\Service\GoogleAuthService;
use App\Service\GoogleClientBuilder\GoogleClientDirector;

class WriteDataUseCase
{
    public function __construct(
        private DriveService $driveService,
        private GoogleClientDirector $googleClientDirector,
        private GoogleAuthService $googleAuthService,
    ) {}

    public function execute(string $path, array $data, string $accessToken): void
    {
        $spreadsheetId = $this->driveService->extractSpreadsheetId($path);
        $client = $this->googleAuthService->validateAccessToken($accessToken);


        $this->driveService->writeCustomRanges(
            $spreadsheetId,
            $data,
            $client
        );
    }

    private function validateDataStructure(array $data): array
    {
        foreach ($data as $entry) {
            if (!isset($entry['sheet'], $entry['range'])) {
                throw new \InvalidArgumentException(
                    'Chaque entrée doit contenir les clés "sheet" et "range"'
                );
            }
        }
        return $data;
    }

}
