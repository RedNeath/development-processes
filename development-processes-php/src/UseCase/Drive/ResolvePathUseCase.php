<?php

namespace App\UseCase\Drive;

use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Service\DriveService;
use App\Service\GoogleClientBuilder\GoogleClientDirector;
use Google\Exception;

readonly class ResolvePathUseCase
{
    public function __construct(
        private DriveService $driveService,
        private GoogleClientDirector $googleClientDirector,
        private AccessTokenRepository $accessTokenRepository,
    ) {}

    /**
     * Exécute le cas d'utilisation.
     *
     * @param string $redirectUri L'uri vers laquelle l'utilisateur a été redirigé
     *  après authentification sur Google.
     * @param string $expiredAccessToken Le token d'accès qui vient d'expirer.
     *
     * @return array Le nouveau token d'accès pour identifier l'utilisateur.
     * @throws NullPointerException Si le refresh token pour le token donné n'a
     *  pas pu être trouvé dans la base de données (il faudra se reconnecter).
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function execute(string $path, string $accessToken): array
    {
        $fullToken = $this->accessTokenRepository->find($accessToken);
        $client = $this->googleClientDirector->makeClientWithAuthContext($fullToken->getRedirectUri());
        return $this->driveService->resolvePath($path, $client);
    }
}