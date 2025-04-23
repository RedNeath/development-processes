<?php

namespace App\Tests\Service;

use Google\Service\Drive\Resource\Files;
use Google_Client;
use PHPUnit\Framework\TestCase;
use App\Service\DriveService;
use App\Entity\PatouneUser;
use App\Service\DriveFiles\DriveFile;
use Google\Service\Drive;
use ReflectionClass;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use App\Exception\UninitialisedAppSpaceException;

class DriveServiceTest extends TestCase
{
    private $parameters;
    private $driveService;

    protected function setUp(): void
    {
        $this->parameters = $this->createMock(ParameterBagInterface::class);
        $this->driveService = new DriveService($this->parameters);
    }

    public function testExtractDocumentId()
    {
        $url = 'https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=drive_link';
        $expectedId = '1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_';

        $this->assertEquals($expectedId, $this->driveService->extractDocumentId($url));
    }

    public function testGetPupilDirectoryName()
    {
        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $expectedName = 'pupil-John-Doe-1';
        $this->assertEquals($expectedName, $this->driveService->getPupilDirectoryName($pupil));
    }

    public function testListRootFiles()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => [
            ['id' => '1', 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.folder', 'name' => 'Folder1'],
            ['id' => '2', 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.spreadsheet', 'name' => 'Spreadsheet1'],
        ]];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $expectedFiles = [
            new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'Folder1'),
            new DriveFile('2', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'Spreadsheet1'),
        ];

        $this->assertEquals($expectedFiles, $this->driveService->listRootFiles($client));
    }

    public function testGetRootItem()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => [
            ['id' => '1' , 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.folder', 'name' => 'Folder1'],
        ]];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'Folder1');

        $this->assertEquals($expectedFile, $this->driveService->getRootItem($client, 'Folder1'));
    }

    public function testGetRootItemNotFound()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => []];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $this->expectException(UninitialisedAppSpaceException::class);
        $this->driveService->getRootItem($client, 'NonExistentFolder');
    }

    public function testGetPupilsDirectory()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => [
            ['id' => '1', 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.folder', 'name' => 'pupils'],
        ]];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'pupils');

        $this->assertEquals($expectedFile, $this->driveService->getPupilsDirectory($client));
    }

    public function testGetPupilDirectory()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => [
            ['id' => '1', 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.folder', 'name' => 'pupil-John-Doe-1'],
        ]];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'pupil-John-Doe-1');

        $this->assertEquals($expectedFile, $this->driveService->getPupilDirectory($client, $pupil));
    }

    public function testGetPupilDirectoryNotFound()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => []];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $this->expectException(UninitialisedAppSpaceException::class);
        $this->driveService->getPupilDirectory($client, $pupil);
    }

    public function testGetPupilFile()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => [
            ['id' => '1', 'kind' => 'drive#file', 'mimeType' => 'application/vnd.google-apps.spreadsheet', 'name' => 'File1'],
        ]];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'File1');

        $this->assertEquals($expectedFile, $this->driveService->getPupilFile($client, $pupil, 'File1'));
    }

    public function testGetPupilFileNotFound()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $files = ['files' => []];

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('listFiles')->willReturn($files);

        $this->parameters->method('get')->with('google_data_root')->willReturn('https://drive.google.com/drive/folders/1QBGvYjvQiRqzg31s1CHdnAoUqmyL7vk_?usp=sharing');

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $this->expectException(UninitialisedAppSpaceException::class);
        $this->driveService->getPupilFile($client, $pupil, 'NonExistentFile');
    }

    public function testCreateSpreadsheet()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $createdFile = new Drive\DriveFile([
            'id' => '1',
            'kind' => 'drive#file',
            'mimeType' => 'application/vnd.google-apps.spreadsheet',
            'name' => 'Spreadsheet1',
        ]);

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('create')->willReturn($createdFile);

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'Spreadsheet1');

        $this->assertEquals($expectedFile, $this->driveService->createSpreadsheet($client, 'parentId', 'Spreadsheet1'));
    }

    public function testCreateDirectory()
    {
        $client = $this->createMock(Google_Client::class);
        $driveService = $this->createMock(Drive::class);
        $createdFile = new Drive\DriveFile([
            'id' => '1',
            'kind' => 'drive#file',
            'mimeType' => 'application/vnd.google-apps.folder',
            'name' => 'Directory1',
        ]);

        $driveService->files = $this->createMock(Files::class);
        $driveService->files->method('create')->willReturn($createdFile);

        $reflection = new ReflectionClass($this->driveService);
        $property = $reflection->getProperty('distantDriveService');
        $property->setValue($this->driveService, $driveService);

        $expectedFile = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'Directory1');

        $this->assertEquals($expectedFile, $this->driveService->createDirectory($client, 'parentId', 'Directory1'));
    }

    public function testCreatePupilSpace()
    {
        $client = $this->createMock(Google_Client::class);
        $pupilsDirectory = new DriveFile('1', 'drive#file', 'application/vnd.google-apps.folder', 'pupils');
        $pupilDirectory = new DriveFile('2', 'drive#file', 'application/vnd.google-apps.folder', 'pupil-John-Doe-1');
        $spreadsheet1 = new DriveFile('3', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'programmes');
        $spreadsheet2 = new DriveFile('4', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'modules');
        $spreadsheet3 = new DriveFile('5', 'drive#file', 'application/vnd.google-apps.spreadsheet', 'exercises');

        $this->driveService = $this->getMockBuilder(DriveService::class)
            ->setConstructorArgs([$this->parameters])
            ->onlyMethods(['getPupilsDirectory', 'createDirectory', 'createSpreadsheet'])
            ->getMock();

        $this->driveService->method('getPupilsDirectory')->willReturn($pupilsDirectory);
        $this->driveService->method('createDirectory')->willReturn($pupilDirectory);
        $this->driveService->method('createSpreadsheet')
            ->willReturnOnConsecutiveCalls($spreadsheet1, $spreadsheet2, $spreadsheet3);

        // Define expectations before calling the method
        $this->driveService->expects($this->exactly(3))->method('createSpreadsheet');

        $pupil = new PatouneUser();
        $pupil->setName('John Doe');
        $pupil->setId(1);

        $this->driveService->createPupilSpace($client, $pupil);
    }
}
