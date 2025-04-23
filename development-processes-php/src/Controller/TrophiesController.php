<?php

namespace App\Controller;

use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Items;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Dto\TrophyDto;
use App\UseCase\Trophies\GetTrophiesListUseCase;

#[OA\Tag(name: 'User trophies')]
class TrophiesController extends AbstractController
{
    public function __construct(
        private readonly GetTrophiesListUseCase $getTrophiesListUseCase,
    )
    {
    }

    /**
     * Renvoie la liste des trophées de l'utilisateur connecté.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/trophies',
        name: 'get_trophies',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'La liste des trophées acquis par l\'utilisateur',
        content: new OA\JsonContent(
            type: 'array',
            items: new Items(
                ref: new Model(type: TrophyDto::class)
            )
        )
    )]
    public function getTrophies(Request $request): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $trophies = $this->getTrophiesListUseCase->execute($accessToken);

        $trophiesOutput = [];
        foreach ($trophies as $trophy) {
            $trophiesOutput[] = new TrophyDto($trophy['id'], $trophy['name'], $trophy['earningDate'], $trophy['type']);
        }

        return $this->json($trophiesOutput, Response::HTTP_OK);
    }
}
