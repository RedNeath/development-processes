<?php

namespace App\Tests\UseCase\Authentication;

use App\Entity\Authentication\AccessToken;
use App\Entity\PatouneUser;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Repository\PatouneUserRepository;
use App\Service\DriveService;
use App\Service\GoogleAuthService;
use App\UseCase\Authentication\CreatePatouneUserProfileIfNotExistsUseCase;
use Doctrine\ORM\EntityManagerInterface;
use Google\Client;
use Google\Service\Oauth2;
use Google\Service\Oauth2\Resource\Userinfo;
use Google\Service\Oauth2\Userinfo as GoogleUserInfo;
use PHPUnit\Framework\TestCase;

class CreatePatouneUserProfileIfNotExistsUseCaseTest extends TestCase
{
    public static function executeUseCaseProvider(): array
    {
        return [
            'New user - should create profile and pupil space' => [
                'email' => 'nouveau@example.com',
                'givenName' => 'Nouveau',
                'familyName' => 'Utilisateur',
                'existingUser' => null,
                'exception' => null
            ],
            'Existing user - should only update token association' => [
                'email' => 'existant@example.com',
                'givenName' => 'Existant',
                'familyName' => 'Utilisateur',
                'existingUser' => true,
                'exception' => null
            ],
            'Invalid token - should throw UnvalidatedAccessToken' => [
                'email' => null,
                'givenName' => null,
                'familyName' => null,
                'existingUser' => null,
                'exception' => UnvalidatedAccessToken::class
            ]
        ];
    }

    /**
     * @dataProvider executeUseCaseProvider
     */
    public function testExecute(
        ?string $email,
        ?string $givenName,
        ?string $familyName,
        ?bool   $existingUser,
        ?string $exception
    ): void
    {
        // Arranging test data and mocks
        $actualException = null;

        // Create mocks for dependencies
        $patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $googleAuthService = $this->getMockBuilder(GoogleAuthService::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['validateAccessToken'])
            ->getMock();
        $driveService = $this->getMockBuilder(DriveService::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['createPupilSpace'])
            ->getMock();

        // Create the use case instance
        $useCase = new CreatePatouneUserProfileIfNotExistsUseCase(
            $patouneUserRepository,
            $entityManager,
            $googleAuthService,
            $driveService
        );

        // Create access token
        $accessToken = $this->createMock(AccessToken::class);
        $accessToken->method('getAccessToken')
            ->willReturn('test-token');

        // Configure client and Google API responses
        $client = $this->createMock(Client::class);

        // Handle exception case for invalid token
        if ($exception === UnvalidatedAccessToken::class) {
            $googleAuthService->method('validateAccessToken')
                ->willThrowException(new UnvalidatedAccessToken('Invalid token'));

            try {
                $useCase->execute($accessToken);
            } catch (\Exception $e) {
                $actualException = get_class($e);
            }

            $this->assertEquals($exception, $actualException);
            return;
        }

        // Set up GoogleAuth behavior
        $googleAuthService->method('validateAccessToken')
            ->willReturn($client);

        // Set up Oauth2 and UserInfo
        $oauth2 = $this->getMockBuilder(Oauth2::class)
            ->disableOriginalConstructor()
            ->getMock();

        $userinfo = $this->createMock(Userinfo::class);
        $googleUserInfo = $this->createMock(GoogleUserInfo::class);

        // We need to use reflection to set the userinfo property on oauth2
        $reflection = new \ReflectionClass($oauth2);
        $property = $reflection->getProperty('userinfo');
        $property->setAccessible(true);
        $property->setValue($oauth2, $userinfo);

        // Configure user info
        $googleUserInfo->method('getEmail')->willReturn($email);
        $googleUserInfo->method('getGivenName')->willReturn($givenName);
        $googleUserInfo->method('getFamilyName')->willReturn($familyName);

        $userinfo->method('get')->willReturn($googleUserInfo);

        // Inject our Oauth2 instance into the test
        $oauth2Instance = $oauth2;

        // Use monkey patch to replace the Oauth2 class instantiation
        $useCase = $this->getMockBuilder(CreatePatouneUserProfileIfNotExistsUseCase::class)
            ->setConstructorArgs([
                $patouneUserRepository,
                $entityManager,
                $googleAuthService,
                $driveService
            ])
            ->onlyMethods(['createOauth2Instance'])
            ->getMock();

        $useCase->method('createOauth2Instance')
            ->willReturn($oauth2Instance);

        // Configure repository behavior based on whether user exists
        $existingPatouneUser = null;
        if ($existingUser) {
            $existingPatouneUser = $this->createMock(PatouneUser::class);
            $existingPatouneUser->method('getEmailAddress')->willReturn($email);

            // Expect addAccessToken to be called
            $existingPatouneUser->expects($this->once())
                ->method('addAccessToken')
                ->with($accessToken);
        }

        $patouneUserRepository->method('findOneBy')
            ->with(['emailAddress' => $email])
            ->willReturn($existingPatouneUser);

        // Configure expectations for entity manager
        if (!$existingUser) {
            // For new user, persist should be called
            $entityManager->expects($this->once())
                ->method('persist')
                ->with($this->callback(function ($user) use ($email, $givenName, $familyName) {
                    $this->assertInstanceOf(PatouneUser::class, $user);
                    return true;
                }));

            // Expect DriveService.createPupilSpace to be called for new users
            $driveService->expects($this->once())
                ->method('createPupilSpace')
                ->with($client, $this->isInstanceOf(PatouneUser::class));
        } else {
            // For existing users, persist should not be called
            $entityManager->expects($this->never())
                ->method('persist');

            // Don't expect createPupilSpace for existing users
            $driveService->expects($this->never())
                ->method('createPupilSpace');
        }

        // Expect flush to be called in all cases
        $entityManager->expects($this->once())
            ->method('flush');

        // Executing the use case
        try {
            $useCase->execute($accessToken);
        } catch (\Exception $e) {
            $actualException = get_class($e);
        }

        // Assert that we got the expected exception (or none)
        $this->assertEquals($exception, $actualException);
    }
}
