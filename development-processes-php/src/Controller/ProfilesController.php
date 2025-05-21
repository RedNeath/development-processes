<?php

namespace App\Controller;

use App\Dto\ProfileDto;
use App\UseCase\Users\GetConnectedUserProfileUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Profiles')]
class ProfilesController extends AbstractController
{
    public function __construct(
        private readonly GetConnectedUserProfileUseCase $getConnectedUserProfileUseCase,
    )
    {
    }

    /**
     * Renvoie les informations du profil de l'utilisateur actuellement connecté.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/profiles/my-profile',
        name: 'get_my_profile',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Les informations du profil de l\'utilisateur connecté',
        content: new OA\JsonContent(
            ref: new Model(type: ProfileDto::class)
        )
    )]
    public function getMyProfile(Request $request): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $userData = $this->getConnectedUserProfileUseCase->execute($accessToken);
        $profile = new ProfileDto(
            $userData['names'],
            $userData['position'],
            $userData['email'],
            $userData['phoneNumber'],
            $userData['profilePictureUri'],
            $userData['websiteUri'],
            $userData['biography'],
            $userData['links'],
            $userData['isThirdPartyProfile']
        );

        return $this->json($profile, Response::HTTP_OK);
    }
}