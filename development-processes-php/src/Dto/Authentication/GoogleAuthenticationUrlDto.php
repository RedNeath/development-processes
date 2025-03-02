<?php

namespace App\Dto\Authentication;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'GoogleAuthenticationUrlDto',
    description: 'Url that must be used by the client for authenticating to a Google account'
)]
class GoogleAuthenticationUrlDto
{
    #[OA\Property(description: 'The url for authenticating to a Google account', type: 'string')]
    public string $authenticationUrl;

    public function __construct(string $authenticationUrl)
    {
        $this->authenticationUrl = $authenticationUrl;
    }
}