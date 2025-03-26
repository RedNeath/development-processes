<?php

namespace App\Controller;

use App\UseCase\Programmes\SubscribeToProgrammeIfNotAlreadySubscribedUseCase;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Programmes manipulation')]
class ProgrammesController extends AbstractController
{
    public function __construct(
        private readonly SubscribeToProgrammeIfNotAlreadySubscribedUseCase $subscribeToProgrammeIfNotAlreadySubscribedUseCase,
    )
    {
    }

    /**
     * Permet à l'utilisateur connecté d'ajouter un programme à sa liste de programmes suivis
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/programmes/{programmeName}/subscribe',
        name: 'subscribe_to_programme',
        methods: ['POST']
    )]
    #[OA\PathParameter(
        name: 'programmeName',
        description: 'Le nom du programme auquel l\'utilisateur souhaite s\'abonner',
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Le programme a été ajouté à la liste des programmes suivis avec succès',
    )]
    public function subscribeToProgramme(Request $request, string $programmeName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $this->subscribeToProgrammeIfNotAlreadySubscribedUseCase->execute($accessToken, $programmeName);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
