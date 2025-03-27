<?php

namespace App\UseCase\Programmes;

use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthService;
use App\Service\SpreadsheetsService;

readonly class GetProgrammeDetailsUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
        private SpreadsheetsService   $spreadsheetsService,
        private GoogleAuthService     $googleAuthService,
    )
    {
    }


    public function execute(string $accessToken, string $programmeName): array
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        $rootProgrammesSpreadsheet = $this->spreadsheetsService->getRootSpreadsheet($client, "programmes");
        $userProgrammesSpreadsheet = $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, "programmes");

        $rootProgrammeSheet = $this->spreadsheetsService->getSheet($rootProgrammesSpreadsheet->getSheets(), $programmeName);
        $userProgrammeSheet = $this->spreadsheetsService->getSheet($userProgrammesSpreadsheet->getSheets(), $programmeName); // Va crash si le module n'est pas parmi ceux des programmes de l'utilisateur.

        $rootProgrammeData = $this->spreadsheetsService->readSheetData($client, $rootProgrammeSheet, $rootProgrammesSpreadsheet->getSpreadsheetId());
        $userProgrammeData = $this->spreadsheetsService->readSheetData($client, $userProgrammeSheet, $userProgrammesSpreadsheet->getSpreadsheetId());

        $modulesData = [];
        foreach ($userProgrammeData['data'] as $moduleData) {
            $modulesData[] = [
                'name' => $moduleData[0]
            ];
        }

        return [
            'name' => $programmeName,
            'personInCharge' => $rootProgrammeData['data'][0][1],
            'modules' => $modulesData
        ];
    }
}
