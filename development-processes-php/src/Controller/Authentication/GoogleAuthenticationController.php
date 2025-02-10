<?php

namespace App\Controller\Authentication;

use App\Dto\Authentication\AccessTokenDto;
use App\Dto\Authentication\GoogleAuthenticationUrlDto;
use App\UseCase\Authentication\GenerateAuthUrlUseCase;
use App\UseCase\Authentication\GetAccessTokenUseCase;
use Google\Exception;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Google authentication')]
class GoogleAuthenticationController extends AbstractController
{
    public function __construct(
        private readonly GenerateAuthUrlUseCase $generateAuthUrlUseCase,
        private readonly GetAccessTokenUseCase  $getAccessTokenUseCase,
    ) {}


    /**
     * Renvoie l'url à utiliser pour se connecter via Google.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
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
    public function getAccessToken(Request $request): JsonResponse
    {
        $accessToken = $this->getAccessTokenUseCase
            ->execute($request->query->get('redirect_uri'), $request->query->get('code'));

        return $this->json(
            new AccessTokenDto($accessToken),
            Response::HTTP_OK,
        );
    }
}