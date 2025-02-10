<?php

namespace App\Service;

use App\Service\GoogleClientBuilder\GoogleClientDirector;
use Google\Exception;

readonly class GoogleAuthService
{
    public function __construct(
        private GoogleClientDirector $googleClientDirector
    ) {}

    /**
     * Renvoie l'adresse vers laquelle le front devra rediriger l'utilisateur
     * pour la connexion via Google.
     *
     * @param string $redirectUri L'uri à laquelle l'utilisateur devra être
     * redirigé après authentification.
     *
     * @returns string L'url de redirection pour s'authentifier.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function getAuthUrl(string $redirectUri): string
    {
        $client = $this->googleClientDirector->makeClient();
        $client->setRedirectUri($redirectUri);

        return $client->createAuthUrl();
    }

    /**
     * Récupère le token d'authentification auprès de Google à l'aide du code
     * du compte venant d'être authentifié.
     *
     * @param string $redirectUri La même uri de redirection que pour la
     * génération de l'url d'authentification (coïncidence des sources).
     * @param string $accountCode Le code du compte authentifié
     *
     * @return array Le token d'authentification de l'utilisateur.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function getAccessToken(string $redirectUri, string $accountCode): array
    {
        $client = $this->googleClientDirector->makeClient();
        $client->setRedirectUri($redirectUri);
        
        // Nécessaire pour recréer le contexte d'authentification
        $client->createAuthUrl();

        $client->fetchAccessTokenWithAuthCode($accountCode);

        return $client->getAccessToken();
    }
}