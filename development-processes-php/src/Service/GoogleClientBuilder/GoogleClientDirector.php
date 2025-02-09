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
}