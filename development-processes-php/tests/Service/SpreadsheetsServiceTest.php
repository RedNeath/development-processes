<?php

namespace App\Tests\Service;

use App\Service\DriveServiceInterface;
use Google\Service\Sheets;
use Google\Service\Sheets\BatchUpdateSpreadsheetRequest;
use Google\Service\Sheets\SheetProperties;
use Google\Service\Sheets\ValueRange;
use PHPUnit\Framework\TestCase;
use App\Service\SpreadsheetsService;
use App\Entity\PatouneUser;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\NullPointerException;
use App\Service\DriveFiles\DriveFile;
use App\Service\Spreadsheets\Sheet;
use Google\Service\Sheets\Request as SheetsRequest;
use Google\Service\Sheets\Spreadsheet;
use Google\Service\Sheets\Sheet as GoogleSheet;
use Google_Client;
use ReflectionClass;

class SpreadsheetsServiceTest extends TestCase
{
    private $driveService;
    private $spreadsheetsService;

    protected function setUp(): void
    {
        $this->driveService = $this->createMock(DriveServiceInterface::class);
        $this->spreadsheetsService = new SpreadsheetsService($this->driveService);
    }

    public function testReadSpreadsheetData()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheetUrl = 'https://docs.google.com/spreadsheets/d/1234567890/edit';
        $spreadsheet = new Spreadsheet();
        $sheet1 = new GoogleSheet();
        $sheet1Properties = new SheetProperties();
        $sheet1Properties->setTitle('Sheet1');
        $sheet1Properties->setSheetId(1);
        $sheet1->setProperties($sheet1Properties);
        $sheet2 = new GoogleSheet();
        $sheet2Properties = new SheetProperties();
        $sheet2Properties->setTitle('Sheet2');
        $sheet2Properties->setSheetId(2);
        $sheet2->setProperties($sheet2Properties);
        $spreadsheet->setSheets([$sheet1, $sheet2]);
        $sheet1Values = new ValueRange();
        $sheet1Values->setValues([['Sheet1 Data']]);
        $sheet2Values = new ValueRange();
        $sheet2Values->setValues([['Sheet2 Data']]);

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn($spreadsheet);
        $sheetsService->spreadsheets_values = $this->createMock(Sheets\Resource\SpreadsheetsValues::class);
        $sheetsService->spreadsheets_values->method('get')->willReturnOnConsecutiveCalls($sheet1Values, $sheet2Values);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $expectedData = [
            'Sheet1' => ['range' => 'A:ZZ', 'data' => [['Sheet1 Data']]],
            'Sheet2' => ['range' => 'A:ZZ', 'data' => [['Sheet2 Data']]],
        ];

        $this->assertEquals($expectedData, $this->spreadsheetsService->readSpreadsheetData($client, $spreadsheetUrl));
    }

    public function testReadSheetData()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $sheet = new GoogleSheet();
        $sheetProperties = new SheetProperties();
        $sheetProperties->setTitle('Sheet1');
        $sheetProperties->setSheetId(1);
        $sheet->setProperties($sheetProperties);
        $spreadsheetId = '1234567890';
        $values = new ValueRange();
        $values->setValues([['Sheet1 Data']]);

        $sheetsService->spreadsheets_values = $this->createMock(Sheets\Resource\SpreadsheetsValues::class);
        $sheetsService->spreadsheets_values->method('get')->willReturn($values);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $expectedData = ['range' => 'A:ZZ', 'data' => [['Sheet1 Data']]];

        $this->assertEquals($expectedData, $this->spreadsheetsService->readSheetData($client, $sheet, $spreadsheetId));
    }

    public function testGetSpreadsheet()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheetId = '1234567890';
        $spreadsheet = new Spreadsheet();

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn($spreadsheet);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->assertEquals($spreadsheet, $this->spreadsheetsService->getSpreadsheet($client, $spreadsheetId));
    }

    public function testGetSpreadsheetThrowsException()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheetId = '1234567890';

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn(null);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->expectException(SpreadsheetNotFoundException::class);
        $this->spreadsheetsService->getSpreadsheet($client, $spreadsheetId);
    }

    public function testGetRootSpreadsheet()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheetName = 'RootSpreadsheet';
        $spreadsheet = new Spreadsheet();

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn($spreadsheet);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->driveService->method('getRootItem')->willReturn(new DriveFile('id', 'kind', 'mimeType', $spreadsheetName));

        $this->assertEquals($spreadsheet, $this->spreadsheetsService->getRootSpreadsheet($client, $spreadsheetName));
    }

    public function testGetUserSpreadsheet()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $patouneUser = new PatouneUser();
        $spreadsheetName = 'UserSpreadsheet';
        $spreadsheet = new Spreadsheet();

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn($spreadsheet);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->driveService->method('getPupilFile')->willReturn(new DriveFile('id', 'kind', 'mimeType', $spreadsheetName));

        $this->assertEquals($spreadsheet, $this->spreadsheetsService->getUserSpreadsheet($client, $patouneUser, $spreadsheetName));
    }

    public function testContainsSheet()
    {
        $sheet1 = new GoogleSheet();
        $sheet1Properties = new SheetProperties();
        $sheet1Properties->setTitle('Sheet1');
        $sheet1Properties->setSheetId(1);
        $sheet1->setProperties($sheet1Properties);

        $sheet2 = new GoogleSheet();
        $sheet2Properties = new SheetProperties();
        $sheet2Properties->setTitle('Sheet2');
        $sheet2Properties->setSheetId(2);
        $sheet2->setProperties($sheet2Properties);

        $sheets = [$sheet1, $sheet2];

        $this->assertTrue($this->spreadsheetsService->containsSheet($sheets, 'Sheet1'));
        $this->assertFalse($this->spreadsheetsService->containsSheet($sheets, 'Sheet3'));
    }

    public function testGetSheet()
    {
        $sheet1 = new GoogleSheet();
        $sheet1Properties = new SheetProperties();
        $sheet1Properties->setTitle('Sheet1');
        $sheet1Properties->setSheetId(1);
        $sheet1->setProperties($sheet1Properties);

        $sheet2 = new GoogleSheet();
        $sheet2Properties = new SheetProperties();
        $sheet2Properties->setTitle('Sheet2');
        $sheet2Properties->setSheetId(2);
        $sheet2->setProperties($sheet2Properties);

        $sheets = [$sheet1, $sheet2];

        $this->assertEquals($sheet1, $this->spreadsheetsService->getSheet($sheets, 'Sheet1'));
        $this->expectException(NullPointerException::class);
        $this->spreadsheetsService->getSheet($sheets, 'Sheet3');
    }

    public function testGetGreatestSheetId()
    {
        $sheet1 = new GoogleSheet();
        $sheet1Properties = new SheetProperties();
        $sheet1Properties->setTitle('Sheet1');
        $sheet1Properties->setSheetId(1);
        $sheet1->setProperties($sheet1Properties);

        $sheet2 = new GoogleSheet();
        $sheet2Properties = new SheetProperties();
        $sheet2Properties->setTitle('Sheet2');
        $sheet2Properties->setSheetId(2);
        $sheet2->setProperties($sheet2Properties);

        $sheet3 = new GoogleSheet();
        $sheet3Properties = new SheetProperties();
        $sheet3Properties->setTitle('Sheet3');
        $sheet3Properties->setSheetId(3);
        $sheet3->setProperties($sheet3Properties);

        $sheets = [$sheet1, $sheet2, $sheet3];

        $this->assertEquals(3, $this->spreadsheetsService->getGreatestSheetId($sheets));
    }

    public function testExtractSpreadsheetId()
    {
        $url = 'https://docs.google.com/spreadsheets/d/1234567890/edit';
        $this->assertEquals('1234567890', $this->spreadsheetsService->extractSpreadsheetId($url));
    }

    public function testCreateSheets()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $sheets = [
            new Sheet('spreadsheetId', "'Sheet1'!A1:B1", [['Data1']]),
            new Sheet('spreadsheetId', "'Sheet2'!A1:B1", [['Data2']]),
        ];
        $expectedRequests = [
            new SheetsRequest(['addSheet' => ['properties' => ['title' => 'Sheet1', 'sheetId' => 1]]]),
            new SheetsRequest(['addSheet' => ['properties' => ['title' => 'Sheet2', 'sheetId' => 2]]]),
        ];

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->expects($this->once())->method('batchUpdate')->with('spreadsheetId', new BatchUpdateSpreadsheetRequest(['requests' => $expectedRequests]));

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->spreadsheetsService->createSheets($client, $sheets);
    }

    public function testDeleteDefaultSheet()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheet = new DriveFile('id', 'kind', 'mimeType', 'name');
        $expectedRequest = new SheetsRequest(['deleteSheet' => ['sheetId' => 0]]);

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->expects($this->once())->method('batchUpdate')->with('id', new BatchUpdateSpreadsheetRequest(['requests' => [$expectedRequest]]));

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->spreadsheetsService->deleteDefaultSheet($client, $spreadsheet);
    }

    public function testDeleteSheet()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $spreadsheet = new Spreadsheet();
        $spreadsheet->setSpreadsheetId('spreadsheetId');
        $sheet = new GoogleSheet();
        $sheetProperties = new SheetProperties();
        $sheetProperties->setTitle('Sheet1');
        $sheetProperties->setSheetId(1);
        $sheet->setProperties($sheetProperties);
        $expectedRequest = new SheetsRequest(['deleteSheet' => ['sheetId' => 1]]);

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->expects($this->once())->method('batchUpdate')->with('spreadsheetId', new BatchUpdateSpreadsheetRequest(['requests' => [$expectedRequest]]));

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->spreadsheetsService->deleteSheet($client, $spreadsheet, $sheet);
    }

    public function testWriteToRange()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $sheet = new Sheet('spreadsheetId', "'Sheet1'!A1:B1", [['Data1']]);
        $spreadsheet = new Spreadsheet();
        $spreadsheet->setSpreadsheetId('spreadsheetId');
        $expectedBody = new ValueRange(['values' => [['Data1']]]);
        $expectedParams = ['valueInputOption' => 'USER_ENTERED'];

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturn($spreadsheet);
        $sheetsService->spreadsheets_values = $this->createMock(Sheets\Resource\SpreadsheetsValues::class);
        $sheetsService->spreadsheets_values->expects($this->once())->method('update')->with('spreadsheetId', "'Sheet1'!A1:B1", $expectedBody, $expectedParams);

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->spreadsheetsService->writeToRange($client, $sheet);
    }

    public function testWriteToRanges()
    {
        $client = $this->createMock(Google_Client::class);
        $sheetsService = $this->createMock(Sheets::class);
        $sheets = [
            new Sheet('spreadsheetId1', "'Sheet1'!A1:B1", [['Data1']]),
            new Sheet('spreadsheetId2', "'Sheet2'!A1:B1", [['Data2']]),
        ];
        $spreadsheet1 = new Spreadsheet();
        $spreadsheet1->setSpreadsheetId('spreadsheetId1');
        $spreadsheet2 = new Spreadsheet();
        $spreadsheet2->setSpreadsheetId('spreadsheetId2');

        $sheetsService->spreadsheets = $this->createMock(Sheets\Resource\Spreadsheets::class);
        $sheetsService->spreadsheets->method('get')->willReturnOnConsecutiveCalls($spreadsheet1, $spreadsheet2);
        $sheetsService->spreadsheets_values = $this->createMock(Sheets\Resource\SpreadsheetsValues::class);
        $sheetsService->spreadsheets_values->expects($this->exactly(2))->method('update');

        $reflection = new ReflectionClass($this->spreadsheetsService);
        $property = $reflection->getProperty('distantSheetService');
        $property->setValue($this->spreadsheetsService, $sheetsService);

        $this->spreadsheetsService->writeToRanges($client, $sheets);
    }
}
