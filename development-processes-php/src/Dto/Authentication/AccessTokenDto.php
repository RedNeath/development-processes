<?php

namespace App\Dto\Authentication;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AccessTokenDto',
    description: 'An object containing an access token to be used as a bearer by the client'
)]
class AccessTokenDto
{
    #[OA\Property(description: 'The token to send to the front', type: 'array', items: new OA\Items(type: 'string'))]
    public array $accessToken;

    public function __construct(array $accessToken)
    {
        $this->accessToken = $accessToken;
    }
}