<?php

namespace App\Tests\Service;

use App\Entity\Authentication\AccessToken;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Repository\PatouneUserRepository;
use App\Service\Factories\OAuth2Factory;
use App\Service\GoogleAuthService;
use App\Service\GoogleClientBuilder\GoogleClientDirector;
use App\Tests\CustomClasses\CustomUserinfo;
use Exception;
use Google\Service\Oauth2;
use Google\Service\Oauth2\Resource\Userinfo;
use Google_Client;
use PHPUnit\Framework\TestCase;
use function PHPUnit\Framework\assertEquals;

class GoogleAuthServiceTest extends TestCase
{
    public static function getAuthUrlProvider(): array
    {
        return ['getAuthUrl() != null' => ["http://redirect.uri", "", null]];
    }

    public static function getAccessTokenProvider(): array
    {
        return ['getAccessToken() instanceof AccessToken' => ["http://redirect.uri", "4/65e161", AccessToken::class, null]];
    }

    public function refreshAccessTokenProvider(): array
    {
        return[
            'refreshAccessToken() instanceof AccessToken' => ["http://refresh.uri", "token", AccessToken::class, null],
            'bad token => NullPointerException' => ["http://refresh.uri", "bad_token", null, NullPointerException::class],
        ];
    }

    public function validateAccessTokenProvider(): array
    {
        return[
            'good token => OK' => ["good_token", null, null],
            'expired token => NullPointerException' => ["expired_token", null, NullPointerException::class],
            'bad token => UnvalidatedAccessToken' => ["bad_token", null, UnvalidatedAccessToken::class],
        ];
    }

    /**
     * @dataProvider getAuthUrlProvider
     */
    public function testGetAuthUrl(string $redirectUri, string $result, ?string $exception): void
    {
        $googleClientDirector = $this->createMock(GoogleClientDirector::class);
        $accessTokenRepository = $this->createMock(AccessTokenRepository::class);
        $patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $oAuth2Factory = $this->createMock(OAuth2Factory::class);
        $googleClient = $this->createMock(Google_Client::class);
        $googleAuthService = new GoogleAuthService($googleClientDirector, $accessTokenRepository, $patouneUserRepository, $oAuth2Factory);

        $googleClientDirector->expects($this->any())
            ->method('makeClient')
            ->willReturn($googleClient);

        $googleClient->expects($this->any())
            ->method('createAuthUrl')
            ->willReturn($result);

        assertEquals($result, $googleAuthService->getAuthUrl($redirectUri));
        assertEquals($exception, null);
    }

    /**
     * @dataProvider getAccessTokenProvider
     */
    public function testGetAccessToken(string $redirectUri, string $accountCode, string $result, ?string $exception): void
    {
        $googleClientDirector = $this->createMock(GoogleClientDirector::class);
        $accessTokenRepository = $this->createMock(AccessTokenRepository::class);
        $patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $oAuth2Factory = $this->createMock(OAuth2Factory::class);
        $oAuth2Connection = $this->createMock(Oauth2::class);
        $oAuth2Connection->userinfo = $this->createMock(Userinfo::class);
        $googleClient = $this->createMock(Google_Client::class);
        $googleAuthService = new GoogleAuthService($googleClientDirector, $accessTokenRepository, $patouneUserRepository, $oAuth2Factory);

        $googleClientDirector->expects($this->any())
            ->method('makeClientWithAuthContext')
            ->willReturn($googleClient);

        $googleClient->expects($this->any())
            ->method('fetchAccessTokenWithAuthCode')
            ->with($accountCode)
            ->willReturn([]);

        $accessTokenRepository->expects($this->any())
            ->method('add')
            ->willReturn(new AccessToken());

        $oAuth2Factory->method('createOAuth2')->willReturn($oAuth2Connection);

        $oAuth2Connection->userinfo->method('get')->willReturn(new CustomUserinfo('email', null, null));

        assertEquals($result, ($googleAuthService->getAccessToken($redirectUri, $accountCode))::class);
        assertEquals($exception, null);
    }

    /**
     * @dataProvider refreshAccessTokenProvider
     */
    public function testRefreshAccessToken(string $redirectUri, string $expiredAccessTokenString, ?string $result, ?string $exception): void
    {
        $actualResult = null;
        $actualException = null;
        $tokenData = new AccessToken();

        $googleClientDirector = $this->createMock(GoogleClientDirector::class);
        $accessTokenRepository = $this->createMock(AccessTokenRepository::class);
        $patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $oAuth2Factory = $this->createMock(OAuth2Factory::class);
        $googleClient = $this->createMock(Google_Client::class);
        $googleAuthService = new GoogleAuthService($googleClientDirector, $accessTokenRepository, $patouneUserRepository, $oAuth2Factory);

        $googleClientDirector->expects($this->any())
            ->method('makeClientWithAuthContext')
            ->willReturn($googleClient);

        $accessTokenRepository->expects($this->any())
            ->method('findOneBy')
            ->willReturn($result? $tokenData: null);
        $accessTokenRepository->expects($this->any())
            ->method('add')
            ->willReturn(new AccessToken());

        $googleClient->expects($this->any())
            ->method('fetchAccessTokenWithRefreshToken')
            ->willReturn([]);

        try {
            $actualResult = ($googleAuthService->refreshAccessToken($redirectUri, $expiredAccessTokenString))::class;
        } catch (Exception $e) {
            $actualException = ($e)::class;
        }

        assertEquals($result, $actualResult);
        assertEquals($exception, $actualException);
    }

    /**
     * @dataProvider validateAccessTokenProvider
     */
    public function testValidateAccessToken(string $accessTokenString, ?string $result, ?string $exception): void
    {
        $actualResult = null;
        $actualException = null;

        $googleClientDirector = $this->createMock(GoogleClientDirector::class);
        $accessTokenRepository = $this->createMock(AccessTokenRepository::class);
        $patouneUserRepository = $this->createMock(PatouneUserRepository::class);
        $oAuth2Factory = $this->createMock(OAuth2Factory::class);
        $googleClient = $this->createMock(Google_Client::class);
        $tokenData = $this->createMock(AccessToken::class);
        $googleAuthService = new GoogleAuthService($googleClientDirector, $accessTokenRepository, $patouneUserRepository, $oAuth2Factory);

        $googleClientDirector->expects($this->any())
            ->method('makeClientWithAuthContext')
            ->willReturn($googleClient);

        $accessTokenRepository->expects($this->any())
            ->method('find')
            ->willReturn($exception === NullPointerException::class? null: $tokenData);

        $googleClient->expects($this->any())
            ->method('verifyIdToken')
            ->willReturn(!$exception);

        $tokenData->expects($this->any())
            ->method('getRedirectUri')
            ->willReturn("");

        try {
            $googleAuthService->validateAccessToken($accessTokenString);
        } catch (Exception $e) {
            $actualException = ($e)::class;
        }

        assertEquals($result, $actualResult);
        assertEquals($exception, $actualException);
    }
}
