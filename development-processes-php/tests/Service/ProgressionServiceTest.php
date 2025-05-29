<?php

namespace App\Tests\Service;

use App\Entity\PatouneUser;
use App\Enum\ProgressionEnum;
use App\Repository\TrophyRepository;
use App\Service\ProgressionService;
use App\Service\Spreadsheets\Sheet;
use App\Service\SpreadsheetsServiceInterface;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google\Service\Sheets\Spreadsheet;
use Google_Client;
use PHPUnit\Framework\TestCase;

class ProgressionServiceTest extends TestCase
{
    private $trophyRepository;
    private $spreadsheetsService;
    private $progressionService;

    protected function setUp(): void
    {
        $this->trophyRepository = $this->createMock(TrophyRepository::class);
        $this->spreadsheetsService = $this->createMock(SpreadsheetsServiceInterface::class);
        $this->progressionService = new ProgressionService($this->trophyRepository, $this->spreadsheetsService);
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
        $rootExerciseSheet = new GoogleSheet();
        $rootExerciseData = [
            'data' => [
                ['Description:', 'Exercise description'],
                ['Parent module:', 'Module1'],
                ['Estimated time for realisation:', '1h20'],
                ['Resource link:', 'https://www.youtube.com/watch?v=jNQXAC9IVRw'],
                ['Start date:', '2025-03-01T09:30:00.460Z'],
                ['End date:', '2025-03-31T09:30:00.460Z'],
                ['Type:', 'Standard'],
            ]
        ];
        $userModulesSpreadsheet = new Spreadsheet();
        $userModulesSpreadsheet->setSpreadsheetId('userModulesSpreadsheetId');;
        $userModuleSheet = new GoogleSheet();
        $userModuleData = [
            'data' => [
                ['Exercise1', ProgressionEnum::IN_PROGRESS],
            ]
        ];

        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturnOnConsecutiveCalls($userExercisesSpreadsheet, $userModulesSpreadsheet);
        $this->spreadsheetsService->method('getSheet')->willReturnOnConsecutiveCalls($userExerciseSheet, $rootExerciseSheet, $userModuleSheet, $rootExerciseSheet);
        $this->spreadsheetsService->method('readSheetData')->willReturnOnConsecutiveCalls($exerciseData, $rootExerciseData, $userModuleData, $rootExerciseData);
        $this->spreadsheetsService->method('writeToRange');
        $this->spreadsheetsService->method('getRootSpreadsheet')->willReturn($rootExercisesSpreadsheet);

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
        $rootExerciseSheet = new GoogleSheet();
        $rootExerciseData = [
            'data' => [
                ['Description:', 'Exercise description'],
                ['Parent module:', 'Module1'],
                ['Estimated time for realisation:', '1h20'],
                ['Resource link:', 'https://www.youtube.com/watch?v=jNQXAC9IVRw'],
                ['Start date:', '2025-03-01T09:30:00.460Z'],
                ['End date:', '2025-03-31T09:30:00.460Z'],
                ['Type:', 'Standard'],
            ]
        ];
        $userModulesSpreadsheet = new Spreadsheet();
        $userModulesSpreadsheet->setSpreadsheetId('userModulesSpreadsheetId');;
        $userModuleSheet = new GoogleSheet();
        $userModuleData = [
            'data' => [
                ['Exercise1', ProgressionEnum::IN_PROGRESS],
            ]
        ];

        $this->spreadsheetsService->method('getUserSpreadsheet')->willReturnOnConsecutiveCalls($userExercisesSpreadsheet, $userModulesSpreadsheet);
        $this->spreadsheetsService->method('getSheet')->willReturnOnConsecutiveCalls($userExerciseSheet, $rootExerciseSheet, $userModuleSheet);
        $this->spreadsheetsService->method('readSheetData')->willReturnOnConsecutiveCalls($exerciseData, $rootExerciseData, $userModuleData);
        $this->spreadsheetsService->method('writeToRange');
        $this->spreadsheetsService->method('getRootSpreadsheet')->willReturn($rootExercisesSpreadsheet);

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
