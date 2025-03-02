<?php

namespace App\Service\GoogleClientBuilder;

use Google\Exception;
use Google_Client;

/**
 * Interface pour les directeurs de construction de clients Google.
 *
 * Pour plus de détails, voir l'implémentation `DefaultGoogleClientDirector`
 */
interface GoogleClientDirector
{
    /**
     * Construit un client google.
     *
     * C'est ici que sont donnés :
     * - le nom de l'application ;
     * - les scopes de permission ;
     * - le chemin vers les secrets ;
     * - et le type d'accès.
     *
     * @return Google_Client Le client Google par défaut.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function makeClient(): Google_Client;

    /**
     * Construit un client google pour le contexte d'authentification donné.
     *
     * C'est ici que sont donnés :
     *  - le nom de l'application ;
     *  - les scopes de permission ;
     *  - le chemin vers les secrets ;
     *  - et le type d'accès.
     * Puis l'url d'authentification est générée.
     *
     * @param string $redirectUri L'uri de redirection utilisée lors de la
     * création du premier client sans contexte.
     *
     * @return Google_Client Le client Google avec contexte d'authentification.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function makeClientWithAuthContext(string $redirectUri): Google_Client;
}