<?php

namespace App\Tests\Service;

use PHPUnit\Framework\TestCase;
use App\Service\FileService;
use App\Service\DriveFiles\DriveFile;
use App\Service\Spreadsheets\Sheet;

class FileServiceTest extends TestCase
{
    private $fileService;

    protected function setUp(): void
    {
        $this->fileService = new FileService();
    }

    public function testFileExists()
    {
        $fileArray = [
            new DriveFile('1', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'File1'),
            new DriveFile('2', 'drive#file', 'application/vnd.google-apps.folder', 'Folder1'),
        ];

        $this->assertTrue($this->fileService->fileExists($fileArray, 'File1', 'application/vnd.google-apps.spreadsheet'));
        $this->assertTrue($this->fileService->fileExists($fileArray, 'Folder1', 'application/vnd.google-apps.folder'));
        $this->assertFalse($this->fileService->fileExists($fileArray, 'NonExistentFile', 'application/vnd.google-apps.spreadsheet'));
    }

    public function testGetSampleData()
    {
        $expectedSheets = [
            new Sheet(null, "'config'!A1:B3", [
                ["Organisation name:", "Projekt patoune"],
                ["Organisation slogan:", "A small paw for education, a great patoune for humanity"],
                ["Organisation logo:", "https://i.postimg.cc/gj3YNYBJ/patoune-projekt-128.png"]
            ])
        ];

        $this->assertEquals($expectedSheets, $this->fileService->getSampleData('configuration'));
    }

    public function testGetSampleDataWithId()
    {
        $expectedSheets = [
            new Sheet('parentId', "'config'!A1:B3", [
                ["Organisation name:", "Projekt patoune"],
                ["Organisation slogan:", "A small paw for education, a great patoune for humanity"],
                ["Organisation logo:", "https://i.postimg.cc/gj3YNYBJ/patoune-projekt-128.png"]
            ])
        ];

        $this->assertEquals($expectedSheets, $this->fileService->getSampleDataWithId('configuration', 'parentId'));
    }
}
