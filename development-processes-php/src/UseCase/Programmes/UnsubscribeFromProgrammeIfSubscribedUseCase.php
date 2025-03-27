<?php

namespace App\UseCase\Programmes;

use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\SpreadsheetsService;

readonly class UnsubscribeFromProgrammeIfSubscribedUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken, string $unsubscribingProgrammeName): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");
        if ($this->spreadsheetsService->containsSheet($userProgrammesSpreadsheet->getSheets(), $unsubscribingProgrammeName)) {
            $userProgrammeSheet = $this->spreadsheetsService->getSheet(
                $userProgrammesSpreadsheet->getSheets(),
                $unsubscribingProgrammeName
            );

            $this->spreadsheetsService->deleteSheet($client, $userProgrammesSpreadsheet, $userProgrammeSheet);

            // On va pas plus loin, ça permet de pouvoir récupérer la progression
            // de l'utilisateur si jamais il se réinscrit après coup.
        }
    }
}
