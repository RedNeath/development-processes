<?php

namespace App\Tests\Service;

use Google\Service\Sheets\Spreadsheet;
use PHPUnit\Framework\TestCase;
use App\Service\ProgressionService;
use App\Entity\PatouneUser;
use App\Enum\ProgressionEnum;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google_Client;
use App\Service\Spreadsheets\Sheet;

class ProgressionServiceTest extends TestCase
{
    private $spreadsheetsService;
    private $progressionService;

    protected function setUp(): void
    {
        $this->spreadsheetsService = $this->createMock(SpreadsheetsServiceInterface::class);
        $this->progressionService = new ProgressionService($this->spreadsheetsService);
    }

    public function testCopyProgrammeModulesWithProgression()
    {
        $client = $this->createMock(Google_Client::class);
        $patouneUser = new PatouneUser();
        $patouneUser->setId(1);
        $patouneUser->setName('John Doe');
        $programmeSheet = new GoogleSheet();
        $programmesSpreadsheetId = 'programmesSpreadsheetId';
        $userProgrammeSheet = new Sheet('userProgrammeSheetId', "'Programme'!A1:B999", []);

        $rootModulesSpreadsheet = new Spreadsheet();
        $rootModulesSpreadsheet->setSpreadsheetId('rootModulesSpreadsheetId');
        $modulesData = [
            'data' => [[], [], [],
                ['Module1'],
                ['Module2'],
                ['Module3'],
            ]
        ];
        $moduleSheet = new GoogleSheet();
        $userModulesSpreadsheet = new Spreadsheet();

        $this->spreadsheetsService->method('getRootSpreadsheet')->willReturn($rootModulesSpreadsheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($modulesData);
        $this->spreadsheetsService->method('getSheet')->willReturn($moduleSheet);
        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturn($userModulesSpreadsheet);
        $this->spreadsheetsService->method('containsSheet')->willReturn(false);
        $this->spreadsheetsService->method('getGreatestSheetId')->willReturn(1);
        $this->spreadsheetsService->method('createSheets');
        $this->spreadsheetsService->method('writeToRange');

        $this->progressionService->copyProgrammeModulesWithProgression($client, $patouneUser, $programmeSheet, $programmesSpreadsheetId, $userProgrammeSheet);

        $expected = [
            ['Module1', ProgressionEnum::YET_TO_BE_DONE],
            ['Module2', ProgressionEnum::YET_TO_BE_DONE],
            ['Module3', ProgressionEnum::YET_TO_BE_DONE]
        ];

        $this->assertEquals($expected, $userProgrammeSheet->data);
    }

    public function testCopyModuleExercisesWithProgression()
    {
        $client = $this->createMock(Google_Client::class);
        $patouneUser = new PatouneUser();
        $patouneUser->setId(1);
        $patouneUser->setName('John Doe');
        $moduleSheet = new GoogleSheet();
        $modulesSpreadsheetId = 'modulesSpreadsheetId';
        $userModuleSheet = new Sheet('userModuleSheetId', "'Module1'!A1:B999", []);

        $exercisesData = [
            'data' => [[], [], [],
                ['Exercise1'],
                ['Exercise2'],
                ['Exercise3'],
            ]
        ];
        $userExercisesSpreadsheet = new Spreadsheet();

        $this->spreadsheetsService->method('readSheetData')->willReturn($exercisesData);
        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturn($userExercisesSpreadsheet);
        $this->spreadsheetsService->method('containsSheet')->willReturn(false);
        $this->spreadsheetsService->method('getGreatestSheetId')->willReturn(1);
        $this->spreadsheetsService->method('createSheets');
        $this->spreadsheetsService->method('writeToRange');

        $this->progressionService->copyModuleExercisesWithProgression($client, $patouneUser, $moduleSheet, $modulesSpreadsheetId, $userModuleSheet);

        $expected = [
            ['Exercise1', ProgressionEnum::YET_TO_BE_DONE],
            ['Exercise2', ProgressionEnum::YET_TO_BE_DONE],
            ['Exercise3', ProgressionEnum::YET_TO_BE_DONE]
        ];

        $this->assertEquals($expected, $userModuleSheet->data);
    }

    public function testMarkExerciseAsCompleted()
    {
        $client = $this->createMock(Google_Client::class);
        $patouneUser = new PatouneUser();
        $patouneUser->setId(1);
        $patouneUser->setName('John Doe');
        $exerciseName = 'Exercise1';

        $userExercisesSpreadsheet = new Spreadsheet();
        $userExercisesSpreadsheet->setSpreadsheetId('userExercisesSpreadsheetId');
        $userExerciseSheet = new GoogleSheet();
        $exerciseData = [
            'data' => [
                ['Status:', ProgressionEnum::YET_TO_BE_DONE],
                ['Module:', 'Module1'],
            ]
        ];
        $revisedExerciseSheet = new Sheet('userExercisesSpreadsheetId', "'Exercise1'!A1:B999", [
            ['Status:', ProgressionEnum::COMPLETED],
            ['Module:', 'Module1'],
            ['End date:', (new \DateTime())->format(\DateTimeInterface::ATOM)],
        ]);
        $rootExercisesSpreadsheet = new Spreadsheet();
        $rootExercisesSpreadsheet->setSpreadsheetId('rootExercisesSpreadsheetId');
        $rootExerciseData = [
            'data' => [
                ['Exercise1', 'Module1'],
            ]
        ];

        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturn($userExercisesSpreadsheet);
        $this->spreadsheetsService->method('getSheet')->willReturn($userExerciseSheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($exerciseData);
        $this->spreadsheetsService->method('writeToRange');
        $this->spreadsheetsService->method('getRootSpreadsheet')->willReturn($rootExercisesSpreadsheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($rootExerciseData);

        $this->progressionService->markExerciseAsCompleted($client, $patouneUser, $exerciseName);

        // Assert that the exercise status is updated to COMPLETED
        $this->assertEquals(ProgressionEnum::COMPLETED, $revisedExerciseSheet->data[0][1]);
    }

    public function testMarkExerciseAsInProgress()
    {
        $client = $this->createMock(Google_Client::class);
        $patouneUser = new PatouneUser();
        $patouneUser->setId(1);
        $patouneUser->setName('John Doe');
        $exerciseName = 'Exercise1';

        $userExercisesSpreadsheet = new Spreadsheet();
        $userExercisesSpreadsheet->setSpreadsheetId('userExercisesSpreadsheetId');
        $userExerciseSheet = new GoogleSheet();
        $exerciseData = [
            'data' => [
                ['Status:', ProgressionEnum::YET_TO_BE_DONE],
                ['Module:', 'Module1'],
            ]
        ];
        $revisedExerciseSheet = new Sheet('userExercisesSpreadsheetId', "'Exercise1'!A1:B999", [
            ['Status:', ProgressionEnum::IN_PROGRESS],
            ['Start date:', (new \DateTime())->format(\DateTimeInterface::ATOM)],
        ]);
        $rootExercisesSpreadsheet = new Spreadsheet();
        $rootExercisesSpreadsheet->setSpreadsheetId('rootExercisesSpreadsheetId');
        $rootExerciseData = [
            'data' => [
                ['Exercise1', 'Module1'],
            ]
        ];

        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturn($userExercisesSpreadsheet);
        $this->spreadsheetsService->method('getSheet')->willReturn($userExerciseSheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($exerciseData);
        $this->spreadsheetsService->method('writeToRange');
        $this->spreadsheetsService->method('getRootSpreadsheet')->willReturn($rootExercisesSpreadsheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($rootExerciseData);

        $this->progressionService->markExerciseAsInProgress($client, $patouneUser, $exerciseName);

        // Assert that the exercise status is updated to IN_PROGRESS
        $this->assertEquals(ProgressionEnum::IN_PROGRESS, $revisedExerciseSheet->data[0][1]);
    }

    public function testChangeModuleExerciseState()
    {
        $client = $this->createMock(Google_Client::class);
        $patouneUser = new PatouneUser();
        $patouneUser->setId(1);
        $patouneUser->setName('John Doe');
        $moduleName = 'Module1';
        $exerciseName = 'Exercise1';
        $state = ProgressionEnum::COMPLETED;

        $userModulesSpreadsheet = new Spreadsheet();
        $userModulesSpreadsheet->setSpreadsheetId('userModulesSpreadsheetId');
        $userModuleSheet = new GoogleSheet();
        $moduleData = [
            'data' => [
                ['Exercise1', ProgressionEnum::YET_TO_BE_DONE],
                ['Exercise2', ProgressionEnum::YET_TO_BE_DONE],
            ]
        ];
        $revisedModuleData = [
            ['Exercise1', ProgressionEnum::COMPLETED],
            ['Exercise2', ProgressionEnum::YET_TO_BE_DONE],
        ];
        $revisedModuleSheet = new Sheet('userModulesSpreadsheetId', "'Module1'!A1:B999", $revisedModuleData);

        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturn($userModulesSpreadsheet);
        $this->spreadsheetsService->method('getSheet')->willReturn($userModuleSheet);
        $this->spreadsheetsService->method('readSheetData')->willReturn($moduleData);
        $this->spreadsheetsService->method('writeToRange');

        $this->progressionService->changeModuleExerciseState($client, $patouneUser, $moduleName, $exerciseName, $state);

        // Assert that the exercise status is updated to COMPLETED
        $this->assertEquals(ProgressionEnum::COMPLETED, $revisedModuleSheet->data[0][1]);
    }
}
