<?php

namespace App\Controller;

use App\Dto\ProfileDto;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\MissingDataException;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\UseCase\Users\EditConnectedUserProfileUseCase;
use App\UseCase\Users\GetConnectedUserProfileUseCase;
use App\UseCase\Users\GetDriveProfileUseCase;
use Google\Service\Exception;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Profiles')]
class ProfilesController extends AbstractController
{
    public function __construct(
        private readonly GetConnectedUserProfileUseCase  $getConnectedUserProfileUseCase,
        private readonly GetDriveProfileUseCase          $getDriveProfileUseCase,
        private readonly EditConnectedUserProfileUseCase $editConnectedUserProfileUseCase,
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
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'L\'authentification a échoué'
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'La configuration est incorrecte'
    )]
    public function getMyProfile(Request $request): JsonResponse
    {
        try {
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
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (Exception|\Google\Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
    }

    /**
     * Renvoie les informations du profil du formateur recherché.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/profiles/{profileName}',
        name: 'get_profile',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Les informations du profil du formateur recherché',
        content: new OA\JsonContent(
            ref: new Model(type: ProfileDto::class)
        )
    )]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'L\'authentification a échoué'
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'La configuration est incorrecte'
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Fichier non-trouvé'
    )]
    public function getProfile(Request $request, string $profileName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');

            $userData = $this->getDriveProfileUseCase->execute($accessToken, $profileName);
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
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (Exception|\Google\Exception|UninitialisedAppSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }
    }

    /**
     * Modifie le profil de l'utilisateur actuellement connecté.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/profiles/my-profile',
        name: 'edit_my_profile',
        methods: ['PUT']
    )]
    #[OA\RequestBody(
        description: 'Le nouvel état du profil (il faut mettre les anciennes données même si elles n\'ont pas été modifiées)',
        content: new Model(type: ProfileDto::class)
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Le profil de l\'utilisateur connecté a été mis à jour'
    )]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'L\'authentification a échoué'
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'La configuration est incorrecte'
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Les données fournies en entrée sont incomplètes'
    )]
    public function editMyProfile(Request $request): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $profileData = json_decode($request->getContent(), true);

            $this->editConnectedUserProfileUseCase->execute($accessToken, $profileData);

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (Exception|\Google\Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (MissingDataException $e) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, previous: $e);
        }
    }
}