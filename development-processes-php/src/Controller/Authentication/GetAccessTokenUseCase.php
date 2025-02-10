<?php

namespace App\Controller\Authentication;

use App\Service\GoogleAuthService;
use Google\Exception;

readonly class GetAccessTokenUseCase
{
    public function __construct(
        private GoogleAuthService $googleAuthService,
    ) {}

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $code Le code d'authentification Google.
     *
     * @return array Le token d'accès pour identifier l'utilisateur.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function execute(string $code): array
    {
        return $this->googleAuthService->getAccessToken($code);
    }
}