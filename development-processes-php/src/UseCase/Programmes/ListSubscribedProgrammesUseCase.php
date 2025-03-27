<?php

namespace App\UseCase\Programmes;

use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\ProgressionService;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsService;

readonly class ListSubscribedProgrammesUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $userProgrammesSheets = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes")->getSheets();
        $rootProgrammesSheets = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes")->getSheets();

        // Juste pour éviter les "Feuille 1" ...
        $matchingProgrammes = [];
        foreach($userProgrammesSheets as $userProgrammeSheet) {
            if ($this->spreadsheetsService->containsSheet($rootProgrammesSheets, $userProgrammeSheet->getProperties()->getTitle())) {
                $matchingProgrammes[] = $userProgrammeSheet;
            }
        }

        return $matchingProgrammes;
    }
}
