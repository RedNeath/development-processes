<?php

namespace App\UseCase\Users;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\MissingDataException;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\GoogleAuthServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Google\Exception;

readonly class EditConnectedUserProfileUseCase
{
    public function __construct(
        private AccessTokenRepository      $accessTokenRepository,
        private GoogleAuthServiceInterface $googleAuthService,
        private EntityManagerInterface     $entityManager
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $accessToken Le token d'accès.
     *
     * @throws MissingDataException S'il manque des données pour la mise à jour.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     */
    public function execute(string $accessToken, array $editedUserData): void
    {
        $this->googleAuthService->validateAccessToken($accessToken);
        $patouneUser = $this->accessTokenRepository->find($accessToken)->getPatouneUser();

        if (is_null($editedUserData['names']) || trim($editedUserData['names']) === "") {
            throw new MissingDataException("Lacking mandatory data for profile update", "names", $editedUserData['names']);
        }

        $patouneUser->setName($editedUserData['names']);
        $patouneUser->setPhoneNumber($editedUserData['phoneNumber']);
        $patouneUser->setProfilePicture($editedUserData['profilePictureUri']);
        $patouneUser->setBiography($editedUserData['biography']);
        $this->entityManager->flush();
    }
}