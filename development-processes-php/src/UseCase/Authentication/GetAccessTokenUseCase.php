<?php

namespace App\UseCase\Authentication;

use App\Entity\Authentication\AccessToken;
use App\Service\GoogleAuthServiceInterface;
use Google\Exception;

readonly class GetAccessTokenUseCase
{
    public function __construct(
        private GoogleAuthServiceInterface $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $redirectUri L'uri vers laquelle l'utilisateur a été redirigé
     * après authentification sur Google.
     * @param string $code Le code d'authentification Google.
     *
     * @return AccessToken Le token d'accès pour identifier l'utilisateur.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function execute(string $redirectUri, string $code): AccessToken
    {
        return $this->googleAuthService->getAccessToken($redirectUri, $code);
    }
}