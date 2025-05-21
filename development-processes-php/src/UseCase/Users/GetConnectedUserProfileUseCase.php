<?php

namespace App\UseCase\Users;

use App\Repository\Authentication\AccessTokenRepository;

readonly class GetConnectedUserProfileUseCase
{
    public function __construct(
        private AccessTokenRepository $accessTokenRepository,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     *
     * @return array Les informations de profil de l'utilisateur connecté.
     */
    public function execute(string $accessToken): array
    {
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        return [
            'names' => $patouneUser->getName(),
            'position' => null,
            'email' => $patouneUser->getEmailAddress(),
            'phoneNumber' => $patouneUser->getPhoneNumber(),
            'profilePictureUri' => $patouneUser->getProfilePicture(),
            'websiteUri' => null,
            'biography' => $patouneUser->getBiography(),
            'links' => null,
            'isThirdPartyProfile' => false,
        ];
    }
}