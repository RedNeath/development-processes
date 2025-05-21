<?php

namespace App\Dto;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfileDto',
    description: 'Représentation d\'un profil utilisateur'
)]
class ProfileDto
{
    #[OA\Property(description: 'Les noms de l\'utilisateur', type: 'string')]
    public string $names;

    #[OA\Property(description: 'Le poste occupé par l\'utilisateur', type: 'string')]
    public ?string $position;

    #[OA\Property(description: 'L\'email de l\'utilisateur', type: 'string')]
    public string $email;

    #[OA\Property(description: 'Le numéro de téléphone de l\'utilisateur', type: 'string')]
    public ?string $phoneNumber;

    #[OA\Property(description: 'L\'URI de la photo de profil de l\'utilisateur', type: 'string')]
    public ?string $profilePictureUri;

    #[OA\Property(description: 'L\'URI du site de l\'utilisateur', type: 'string')]
    public ?string $websiteUri;

    #[OA\Property(description: 'La biographie de l\'utilisateur', type: 'string')]
    public ?string $biography;

    #[OA\Property(description: 'Une liste de liens vers les réseaux de l\'utilisateur', type: 'string')]
    public ?array $links;

    #[OA\Property(description: 'Si l\'utilisateur est un utilisateur réel (false) ou si le présent profil est tiré d\'un fichier de données (true)', type: 'string')]
    public bool $isThirdPartyProfile;

    public function __construct(
        string  $names,
        ?string $position,
        string  $email,
        ?string $phoneNumber,
        ?string $profilePictureUri,
        ?string $websiteUri,
        ?string $biography,
        ?array  $links,
        bool    $isThirdPartyProfile,
    )
    {
        $this->names = $names;
        $this->position = $position;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
        $this->profilePictureUri = $profilePictureUri;
        $this->websiteUri = $websiteUri;
        $this->biography = $biography;
        $this->links = $links;
        $this->isThirdPartyProfile = $isThirdPartyProfile;
    }
}