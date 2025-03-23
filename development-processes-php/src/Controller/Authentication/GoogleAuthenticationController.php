<?php

namespace App\Controller\Authentication;

use App\Dto\Authentication\AccessTokenDto;
use App\Dto\Authentication\GoogleAuthenticationUrlDto;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\UseCase\Authentication\CreatePatouneUserProfileIfNotExistsUseCase;
use App\UseCase\Authentication\GenerateAuthUrlUseCase;
use App\UseCase\Authentication\GetAccessTokenUseCase;
use App\UseCase\Authentication\RefreshAccessTokenUseCase;
use App\UseCase\Drive\CreateConfigurationWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateExercisesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateModulesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateProfilesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateProgrammesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreatePupilsDirectoryIfNotExistsUseCase;
use App\UseCase\Drive\CreateTranslationsWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\ListRootFilesUseCase;
use App\UseCase\Miscellaneous\GetUserCountUseCase;
use Google\Exception;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Google authentication')]
class GoogleAuthenticationController extends AbstractController
{
    public function __construct(
        private readonly GenerateAuthUrlUseCase                          $generateAuthUrlUseCase,
        private readonly GetAccessTokenUseCase                           $getAccessTokenUseCase,
        private readonly RefreshAccessTokenUseCAse                       $refreshAccessTokenUseCase,
        private readonly GetUserCountUseCase                             $getUserCountUseCase,
        private readonly CreateProgrammesWithSampleIfNotExistsUseCase    $createProgrammesWithSampleIfNotExistsUseCase,
        private readonly CreateModulesWithSampleIfNotExistsUseCase       $createModulesWithSampleIfNotExistsUseCase,
        private readonly CreateExercisesWithSampleIfNotExistsUseCase     $createExercisesWithSampleIfNotExistsUseCase,
        private readonly CreateProfilesWithSampleIfNotExistsUseCase      $createProfilesWithSampleIfNotExistsUseCase,
        private readonly CreateTranslationsWithSampleIfNotExistsUseCase  $createTranslationsWithSampleIfNotExistsUseCase,
        private readonly CreateConfigurationWithSampleIfNotExistsUseCase $createConfigurationWithSampleIfNotExistsUseCase,
        private readonly CreatePupilsDirectoryIfNotExistsUseCase         $createPupilsDirectoryIfNotExistsUseCase,
        private readonly ListRootFilesUseCase                            $listRootFilesUseCase,
        private readonly CreatePatouneUserProfileIfNotExistsUseCase      $createPatouneUserProfileIfNotExistsUseCase,
    )
    {
    }


    /**
     * Renvoie l'url à utiliser pour se connecter via Google.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    #[Security()]
    #[Route(
        path: '/api/google-auth-url',
        name: 'google_authentication_url',
        methods: ['GET']
    )]
    #[OA\QueryParameter(
        name: 'redirect_uri',
        description: 'L\'uri vers laquelle rediriger l\'utilisateur après connexion',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'L\'url d\'authentification Google',
        content: new OA\JsonContent(
            ref: new Model(type: GoogleAuthenticationUrlDto::class)
        )
    )]
    public function getAuthenticationUrl(Request $request): JsonResponse
    {
        $authenticationUrl = $this->generateAuthUrlUseCase
            ->execute($request->query->get('redirect_uri'));

        return $this->json(
            new GoogleAuthenticationUrlDto($authenticationUrl),
            Response::HTTP_OK,
        );
    }


    /**
     * Renvoie le token d'accès Google de la connexion correspondant au code
     * donné.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    #[Security()]
    #[Route(
        path: '/api/google-access-token',
        name: 'google_access_token',
        methods: ['GET']
    )]
    #[OA\QueryParameter(
        name: 'redirect_uri',
        description: 'L\'uri à laquelle le client a été redirigé après
                      authentification',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\QueryParameter(
        name: 'code',
        description: 'Le code fourni par Google pour authentifier la connexion',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'L\'access token Google. Pour des raisons de confidentialité,
                      aucune donnée personnelle de l\'utilisateur n\'est remontée
                      jusqu\'à l\'interface.',
        content: new OA\JsonContent(
            ref: new Model(type: AccessTokenDto::class)
        )
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Erreur de configuration Google'
    )]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'L\'authentification a échoué'
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Fichier introuvable'
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'Impossible de créer les fichiers nécessaires'
    )]
    public function getAccessToken(Request $request): JsonResponse
    {
        try {
            // Récupération du token
            $accessToken = $this->getAccessTokenUseCase
                ->execute($request->query->get('redirect_uri'), $request->query->get('code'));

            // Initialisation de l'appli si besoin
            $userCount = $this->getUserCountUseCase->execute();
            $rootDirectoryFiles = $this->listRootFilesUseCase->execute($accessToken->getAccessToken());
            if ($userCount === 0) {

                $this->createProgrammesWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createModulesWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createExercisesWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createProfilesWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createTranslationsWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createConfigurationWithSampleIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
                $this->createPupilsDirectoryIfNotExistsUseCase->execute($accessToken->getAccessToken(), $rootDirectoryFiles);
            }

            // Création du profil utilisateur s'il est nouveau
            $this->createPatouneUserProfileIfNotExistsUseCase->execute($accessToken);

            return $this->json(
                new AccessTokenDto($accessToken->getAccessToken(), $accessToken->getExpiryDate()),
                Response::HTTP_OK,
            );
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (\Google\Service\Exception|UninitialisedAppSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }
    }


    /**
     * Rafraîchit le token d'accès Google en cas d'expiration.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Exception Si la configuration d'authentification est incorrecte.
     * @throws HttpException Si le refresh token pour le token donné n'a pas pu
     * être trouvé dans la base de données (il faudra se reconnecter).
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/refresh-google-access-token',
        name: 'refresh_google_access_token',
        methods: ['GET']
    )]
    #[OA\QueryParameter(
        name: 'redirect_uri',
        description: 'L\'uri à laquelle le client a été redirigé après
                      authentification',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'L\'access token Google. Pour des raisons de confidentialité,
                      aucune donnée personnelle de l\'utilisateur n\'est remontée
                      jusqu\'à l\'interface.',
        content: new OA\JsonContent(
            ref: new Model(type: AccessTokenDto::class)
        )
    )]
    public function refreshAccessToken(Request $request): JsonResponse
    {
        try {
            $accessToken = $this->refreshAccessTokenUseCase
                ->execute(
                    $request->query->get('redirect_uri'),
                    $request->headers->get('x-authorization')
                );
        } catch (NullPointerException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }


        return $this->json(
            new AccessTokenDto($accessToken->getAccessToken(), $accessToken->getExpiryDate()),
            Response::HTTP_OK,
        );
    }
}