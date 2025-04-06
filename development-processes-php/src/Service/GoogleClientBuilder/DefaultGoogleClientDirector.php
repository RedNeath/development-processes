<?php

namespace App\Service\GoogleClientBuilder;

use Google\Exception;
use Google_Client;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class DefaultGoogleClientDirector implements GoogleClientDirector
{
    private Google_Client $client;

    public function __construct(
        private readonly ParameterBagInterface $parameters,
    )
    {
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

        return $this->client;
    }

    /**
     * Crée un client Google avec un contexte d'authentification.
     *
     * En plus de la configuration par défaut appliquée par `makeClient`, cette méthode :
     * - configure une URL de redirection OAuth ;
     * - génère une URL d'authentification.
     *
     * @param string $redirectUri URL de redirection après l'authentification OAuth.
     *
     * @return Google_Client Le client Google configuré avec le contexte d'authentification.
     * @throws Exception Si une erreur survient lors de la génération de l'URL d'authentification.
     */
    public function makeClientWithAuthContext(string $redirectUri): Google_Client
    {
        $this->makeClient();
        $this->client->getOAuth2Service();
        $this->client->setRedirectUri($redirectUri);
        $this->client->createAuthUrl();

        return $this->client;
    }
}