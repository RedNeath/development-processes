<?php

namespace App\Controller\Authentication;

use App\Dto\Authentication\GoogleAuthenticationUrlDto;
use App\UseCase\Authentication\GenerateAuthUrlUseCase;
use Google\Exception;
use Nelmio\ApiDocBundle\Annotation\Model;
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
        private readonly GenerateAuthUrlUseCase $generateAuthUrlUseCase
    ) {}


    /**
     * Renvoie l'url à utiliser pour se connecter via Google.
     *
     * @throws Exception Si la configuration d'authentification est incorrecte.
     */
    #[Route('/api/google-auth-url',
        name: 'google_authentication-url',
        methods: ['GET']
    )]
    #[OA\QueryParameter(
        name: 'redirect_uri',
        description: 'Uri to be redirected to after connexion to Google',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Google authentication url',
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
}