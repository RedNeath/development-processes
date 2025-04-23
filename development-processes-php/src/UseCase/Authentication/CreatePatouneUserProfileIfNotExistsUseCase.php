<?php

namespace App\UseCase\Authentication;

use App\Entity\Authentication\AccessToken;
use App\Entity\PatouneUser;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\UninitialisedAppSpaceException;
use App\Repository\PatouneUserRepository;
use App\Service\DriveServiceInterface;
use App\Service\Factories\OAuth2Factory;
use App\Service\GoogleAuthServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Google\Exception;
use Google\Service\Oauth2;

readonly class CreatePatouneUserProfileIfNotExistsUseCase
{
    public function __construct(
        private PatouneUserRepository      $patouneUserRepository,
        private EntityManagerInterface     $entityManager,
        private GoogleAuthServiceInterface $googleAuthService,
        private DriveServiceInterface      $driveService,
        private OAuth2Factory              $oAuth2Factory,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param AccessToken $accessToken Le token de connexion permettant de
     *                                 récupérer les infos sur l'utilisateur.
     *
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé dans la base de données.
     * @throws UninitialisedAppSpaceException Si le dossier des stagiaires n'a pas pu être trouvé.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws \Google\Service\Exception Si le fichier souhaité n'a pas pu être créé.
     */
    public function execute(AccessToken $accessToken): void
    {
        $client = $this->googleAuthService->validateAccessToken($accessToken->getAccessToken());
        $connection = $this->oAuth2Factory->createOAuth2($client);

        $googleUserInfo = $connection->userinfo->get();
        $patouneUser = $this->patouneUserRepository->findOneBy(['emailAddress' => $googleUserInfo->getEmail()]);

        if (is_null($patouneUser)) {
            $newUser = true;
            $patouneUser = new PatouneUser();

            $patouneUser->setName($googleUserInfo->getGivenName() . ' ' . $googleUserInfo->getFamilyName());
            $patouneUser->setEmailAddress($googleUserInfo->getEmail());
            $this->entityManager->persist($patouneUser);
        }
        $accessToken->setPatouneUser($patouneUser);
        $patouneUser->addAccessToken($accessToken);
        $this->entityManager->flush();

        if (isset($newUser) && $newUser) {
            // On est obligés de le faire après parce que sinon on n'a pas l'ID
            // de l'utilisateur
            $this->driveService->createPupilSpace($client, $patouneUser);
        }
    }
}