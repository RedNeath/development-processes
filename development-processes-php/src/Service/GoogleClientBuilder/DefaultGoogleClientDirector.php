<?php

namespace App\Service\GoogleClientBuilder;

use Google\Exception;
use Google\Service\Drive;
use Google\Service\Sheets;
use Google_Client;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class DefaultGoogleClientDirector implements GoogleClientDirector
{
    private Google_Client $client;

    public function __construct(
        private readonly ParameterBagInterface $parameters,
    ) {
        $this->client = new Google_Client();
    }

    /**
     * Construit un client google avec les paramètres par défaut.
     *
     * C'est ici que sont donnés :
     * - le nom de l'application (depuis les constantes d'environnement) ;
     * - les scopes de permission (Drive, Sheets, informations de profil, ...) ;
     * - le chemin vers les secrets ;
     * - et le type d'accès.
     *
     * @return Google_Client Le client Google par défaut.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function makeClient(): Google_Client
    {
        $this->client->setApplicationName($this->parameters->get('google_client_name'));
        $this->client->setScopes($this->parameters->get('google_scopes'));
        $this->client->setAuthConfig($this->parameters->get('google_secrets'));
        $this->client->setAccessType($this->parameters->get('google_access_type'));
        $this->client->addScope(Sheets::SPREADSHEETS);
        $this->client->setDeveloperKey("AIzaSyDvovtEBn_h-MVXjTC3w3cj6x-Hvww0fQQ");

        return $this->client;
    }

    public function makeClientWithAuthContext(string $redirectUri): Google_Client
    {
        $this->makeClient();
        $this->client->addScope([
            Sheets::SPREADSHEETS,
            Drive::DRIVE_FILE
        ]);
        $this->client->setDeveloperKey("AIzaSyDvovtEBn_h-MVXjTC3w3cj6x-Hvww0fQQ");
        $this->client->setRedirectUri($redirectUri);
        $this->client->createAuthUrl();

        return $this->client;
    }
}