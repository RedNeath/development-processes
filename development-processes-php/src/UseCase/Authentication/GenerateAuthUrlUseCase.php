<?php

namespace App\UseCase\Authentication;

use App\Service\GoogleAuthServiceInterface;
use Google\Exception;

readonly class GenerateAuthUrlUseCase
{
    public function __construct(
        private GoogleAuthServiceInterface $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $redirectUri L'uri à laquelle l'utilisateur devra être
     * redirigé après authentification.
     *
     * @returns string L'url de redirection pour s'authentifier.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function execute(string $redirectUri): string
    {
        return $this->googleAuthService->getAuthUrl($redirectUri);
    }
}