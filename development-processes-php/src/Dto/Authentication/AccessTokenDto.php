<?php

namespace App\Dto\Authentication;

use DateTimeInterface;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AccessTokenDto',
    description: 'Un objet contenant un access token et une date d\'expiration à destination du client'
)]
class AccessTokenDto
{
    #[OA\Property(description: 'Le token à renvoyer vers le front', type: 'string')]
    public string $accessToken;

    #[OA\Property(description: 'La date d\'expiration du token sous forme de timestamp UNIX', type: 'integer')]
    public int $expiryDate;

    public function __construct(string $accessToken, DateTimeInterface $expiryDate)
    {
        $this->accessToken = $accessToken;
        $this->expiryDate = $expiryDate->getTimestamp();
    }
}