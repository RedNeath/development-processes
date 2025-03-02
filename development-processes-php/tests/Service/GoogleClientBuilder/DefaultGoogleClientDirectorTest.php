<?php

namespace App\Tests\Service\GoogleClientBuilder;

use App\Service\GoogleClientBuilder\DefaultGoogleClientDirector;
use Google\Client;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use function PHPUnit\Framework\assertEquals;

class DefaultGoogleClientDirectorTest extends TestCase
{
    public static function makeClientProvider(): array
    {
        return ['makeClient() instanceof Google_Client' => [Client::class, null]];
    }

    public static function makeClientWithAuthContextProvider(): array
    {
        return ['makeClientWithAuthContext() instanceof Google_Client' => ["http://redirect.uri", Client::class, null]];
    }

    /**
     * @dataProvider makeClientProvider
     */
    public function testMakeClient(?string $result, ?string $exception): void
    {
        $parameterBagInterface = $this->createMock(ParameterBagInterface::class);
        $defaultGoogleClientDirector = new DefaultGoogleClientDirector($parameterBagInterface);

        $parameterBagInterface->expects($this->any())
            ->method('get')
            ->willReturnOnConsecutiveCalls(
                "Patoune projekt",
                [
                    "https://www.googleapis.com/auth/userinfo.email",
                    "https://www.googleapis.com/auth/userinfo.profile",
                    "https://www.googleapis.com/auth/drive",
                    "https://www.googleapis.com/auth/spreadsheets",
                ],
                "config/secrets/google-credentials.json",
                "offline"
            );

        assertEquals($result, ($defaultGoogleClientDirector->makeClient())::class);
        assertEquals($exception, null);
    }

    /**
     * @dataProvider makeClientWithAuthContextProvider
     */
    public function testMakeClientWithAuthContext(string $redirectUri, ?string $result, ?string $exception): void
    {
        $parameterBagInterface = $this->createMock(ParameterBagInterface::class);
        $defaultGoogleClientDirector = new DefaultGoogleClientDirector($parameterBagInterface);

        $parameterBagInterface->expects($this->any())
            ->method('get')
            ->willReturnOnConsecutiveCalls(
                "Patoune projekt",
                [
                    "https://www.googleapis.com/auth/userinfo.email",
                    "https://www.googleapis.com/auth/userinfo.profile",
                    "https://www.googleapis.com/auth/drive",
                    "https://www.googleapis.com/auth/spreadsheets",
                ],
                "config/secrets/google-credentials.json",
                "offline"
            );

        assertEquals($result, ($defaultGoogleClientDirector->makeClientWithAuthContext($redirectUri))::class);
        assertEquals($exception, null);
    }
}
