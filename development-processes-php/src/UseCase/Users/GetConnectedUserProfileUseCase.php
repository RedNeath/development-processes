<?php

namespace App\UseCase\Users;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use Google\Exception;

readonly class GetConnectedUserProfileUseCase
{
    public function __construct(
        private AccessTokenRepository      $accessTokenRepository,
        private GoogleAuthServiceInterface $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     *
     * @return array Les informations de profil de l'utilisateur connecté.
     *
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     */
    public function execute(string $accessToken): array
    {
        $this->googleAuthService->validateAccessToken($accessToken);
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