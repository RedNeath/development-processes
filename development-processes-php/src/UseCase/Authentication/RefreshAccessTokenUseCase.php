<?php

namespace App\UseCase\Authentication;

use App\Entity\Authentication\AccessToken;
use App\Exception\NullPointerException;
use App\Service\GoogleAuthServiceInterface;
use Google\Exception;

readonly class RefreshAccessTokenUseCase
{
    public function __construct(
        private GoogleAuthServiceInterface $googleAuthService,
    )
    {
    }

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $redirectUri L'uri vers laquelle l'utilisateur a été redirigé
     *  après authentification sur Google.
     * @param string $expiredAccessToken Le token d'accès qui vient d'expirer.
     *
     * @return AccessToken Le nouveau token d'accès pour identifier l'utilisateur.
     * @throws NullPointerException Si le refresh token pour le token donné n'a
     *  pas pu être trouvé dans la base de données (il faudra se reconnecter).
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function execute(string $redirectUri, string $expiredAccessToken): AccessToken
    {
        return $this->googleAuthService->refreshAccessToken($redirectUri, $expiredAccessToken);
    }
}