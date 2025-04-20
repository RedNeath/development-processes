<?php

namespace App\Service\Factories;

use Google\Service\Oauth2;
use Google_Client;

class OAuth2Factory
{
    public function createOAuth2(Google_Client $client): OAuth2
    {
        return new OAuth2($client);
    }
}
