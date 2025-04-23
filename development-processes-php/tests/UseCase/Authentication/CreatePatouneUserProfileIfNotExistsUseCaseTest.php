<?php

namespace App\Tests\UseCase\Authentication;

use App\Service\Factories\OAuth2Factory;
use App\Tests\CustomClasses\CustomUserinfo;
use Google\Service\Oauth2\Resource\Userinfo;
use PHPUnit\Framework\TestCase;
use App\UseCase\Authentication\CreatePatouneUserProfileIfNotExistsUseCase;
use App\Entity\Authentication\AccessToken;
use App\Entity\PatouneUser;
use App\Repository\PatouneUserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\GoogleAuthServiceInterface;
use App\Service\DriveServiceInterface;
use Google\Service\Oauth2;
use Google\Client;

class CreatePatouneUserProfileIfNotExistsUseCaseTest extends TestCase
{
    private $patouneUserRepository;
    private $entityManager;
    private $googleAuthService;
    private $driveService;
    private $oauth2Factory;
    private $useCase;

    protected function setUp(): void
    {
        $this->patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->googleAuthService = $this->createMock(GoogleAuthServiceInterface::class);
        $this->driveService = $this->createMock(DriveServiceInterface::class);
        $this->oauth2Factory = $this->createMock(OAuth2Factory::class);

        $this->useCase = new CreatePatouneUserProfileIfNotExistsUseCase(
            $this->patouneUserRepository,
            $this->entityManager,
            $this->googleAuthService,
            $this->driveService,
            $this->oauth2Factory
        );
    }

    public function testExecuteWithExistingUser()
    {
        $accessToken = new AccessToken();
        $accessToken->setAccessToken('valid_token');

        $googleUserInfo = new CustomUserinfo('existinguser@example.com', null, null);

        $patouneUser = new PatouneUser();
        $patouneUser->setEmailAddress('existinguser@example.com');

        $client = $this->createMock(Client::class);
        $oauth2 = $this->createMock(Oauth2::class);
        $oauth2->userinfo = $this->createMock(Userinfo::class);
        $oauth2->userinfo->method('get')->willReturn($googleUserInfo);

        $this->googleAuthService->method('validateAccessToken')->willReturn($client);
        $this->patouneUserRepository->method('findOneBy')->willReturn($patouneUser);
        $this->entityManager->expects($this->once())->method('flush');
        $this->oauth2Factory->method('createOAuth2')->willReturn($oauth2);

        $this->useCase->execute($accessToken);

        $this->assertEquals($patouneUser, $accessToken->getPatouneUser());
        $this->assertTrue(in_array($accessToken, $patouneUser->getAccessTokens()->toArray()));
    }

    public function testExecuteWithNewUser()
    {
        $accessToken = new AccessToken();
        $accessToken->setAccessToken('valid_token');

        $googleUserInfo = new CustomUserinfo('newuser@example.com', 'John', 'Doe');

        $client = $this->createMock(Client::class);
        $oauth2 = $this->createMock(Oauth2::class);
        $oauth2->userinfo = $this->createMock(Userinfo::class);
        $oauth2->userinfo->method('get')->willReturn($googleUserInfo);

        $this->googleAuthService->method('validateAccessToken')->willReturn($client);
        $this->patouneUserRepository->method('findOneBy')->willReturn(null);
        $this->entityManager->expects($this->once())->method('flush');
        $this->driveService->expects($this->once())->method('createPupilSpace')->with($client, $this->isInstanceOf(PatouneUser::class));
        $this->oauth2Factory->method('createOAuth2')->willReturn($oauth2);

        $this->useCase->execute($accessToken);

        $patouneUser = $accessToken->getPatouneUser();
        $this->assertNotNull($patouneUser);
        $this->assertEquals('John Doe', $patouneUser->getName());
        $this->assertEquals('newuser@example.com', $patouneUser->getEmailAddress());
        $this->assertTrue(in_array($accessToken, $patouneUser->getAccessTokens()->toArray()));
    }
}
