<?php

namespace App\Service;

use App\Entity\Authentication\AccessToken;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Repository\Authentication\AccessTokenRepository;
use App\Repository\PatouneUserRepository;
use App\Service\Factories\OAuth2Factory;
use App\Service\GoogleClientBuilder\GoogleClientDirector;
use Google\Exception;
use Google_Client;

readonly class GoogleAuthService implements GoogleAuthServiceInterface
{
    public function __construct(
        private GoogleClientDirector  $googleClientDirector,
        private AccessTokenRepository $accessTokenRepository,
        private PatouneUserRepository $patouneUserRepository,
        private OAuth2Factory         $oAuth2Factory,
    )
    {
    }

    /**
     * Renvoie l'adresse vers laquelle le front devra rediriger l'utilisateur
     * pour la connexion via Google.
     *
     * @param string $redirectUri L'uri à laquelle l'utilisateur devra être
     * redirigé après authentification.
     *
     * @returns string L'url de redirection pour s'authentifier.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function getAuthUrl(string $redirectUri): string
    {
        $client = $this->googleClientDirector->makeClient();
        $client->setRedirectUri($redirectUri);

        return $client->createAuthUrl();
    }

    /**
     * Récupère le token d'authentification auprès de Google à l'aide du code
     * du compte venant d'être authentifié.
     *
     * @param string $redirectUri La même uri de redirection que pour la
     * génération de l'url d'authentification (coïncidence des sources).
     * @param string $accountCode Le code du compte authentifié
     *
     * @return AccessToken Le token d'authentification de l'utilisateur.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    public function getAccessToken(string $redirectUri, string $accountCode): AccessToken
    {
        $client = $this->googleClientDirector->makeClientWithAuthContext($redirectUri);
        $accessToken = $client->fetchAccessTokenWithAuthCode($accountCode);
        $connection = $this->oAuth2Factory->createOAuth2($client);

        $patouneUser = $this->patouneUserRepository->findOneBy(['emailAddress' => $connection->userinfo->get()->getEmail()]);
        if (!is_null($patouneUser) && !array_key_exists('refresh_token', $accessToken)) {
            $currentToken = $patouneUser->getAccessTokens()
                ->filter(fn (AccessToken $tkn) => !is_null($tkn->getRefreshToken()))
                ->first();

            $accessToken['refresh_token'] = $currentToken->getRefreshToken();
            $this->accessTokenRepository->remove($currentToken);
        }

        return $this->accessTokenRepository->add($accessToken, $redirectUri);
    }

    /**
     * Récupère un nouvel access token à partir du refresh token lui étant
     * associé en base de données.
     *
     * @param string $redirectUri La même uri de redirection que pour la
     *  génération de l'url d'authentification (coïncidence des sources).
     * @param string $expiredAccessTokenString L'access token qui a expiré
     *
     * @return AccessToken Le nouvel token d'authentification de l'utilisateur.
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws NullPointerException Si le refresh token pour le token donné n'a
     * pas pu être trouvé dans la base de données (il faudra se reconnecter).
     */
    public function refreshAccessToken(string $redirectUri, string $expiredAccessTokenString): AccessToken
    {
        $expiredAccessToken = $this->accessTokenRepository
            ->findOneBy(['accessToken' => $expiredAccessTokenString, 'redirectUri' => $redirectUri]);
        if (is_null($expiredAccessToken)) {
            throw new NullPointerException(
                "Expired access token not found in the database.",
                $expiredAccessTokenString
            );
        }

        $client = $this->googleClientDirector->makeClientWithAuthContext($redirectUri);
        $newAccessToken = $client->fetchAccessTokenWithRefreshToken($expiredAccessToken->getRefreshToken());
        $newAccessToken['patouneUser'] = $expiredAccessToken->getPatouneUser();
        $newAccessToken['refresh_token'] = $expiredAccessToken->getRefreshToken();

        $this->accessTokenRepository->remove($expiredAccessToken);
        return $this->accessTokenRepository->add(accessTokenData: $newAccessToken, redirectUri: $redirectUri);
    }

    /**
     * Notifie le service Google pour vérifier l'authenticité d'un token d'accès.
     *
     * @param string $accessTokenString L'access token à vérifier.
     *
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws NullPointerException Si le token donné n'a pas pu être trouvé
     * dans la base de données.
     * @throws UnvalidatedAccessToken Si le token d'accès a été refusé par Google.
     */
    public function validateAccessToken(string $accessTokenString): Google_Client
    {
        $accessToken = $this->accessTokenRepository->find($accessTokenString);
        if (is_null($accessToken))
            throw new NullPointerException("Access token not found in the database.", $accessTokenString);

        $client = $this->googleClientDirector->makeClientWithAuthContext($accessToken->getRedirectUri());

        $client->setAccessToken($accessToken->getAccessToken());

        $authorised = $client->verifyIdToken($accessToken->getTokenId());
        if (!$authorised) throw new UnvalidatedAccessToken("Incorrect access token.", $accessTokenString);

        return $client;
    }
}