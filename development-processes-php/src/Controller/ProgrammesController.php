<?php

namespace App\Controller;

use App\Dto\DetailedProgrammeDto;
use App\Dto\ModuleDto;
use App\Dto\ProgrammeDto;
use App\UseCase\Programmes\GetProgrammeDetailsUseCase;
use App\UseCase\Programmes\ListSubscribedProgrammesUseCase;
use App\UseCase\Programmes\SubscribeToProgrammeIfNotAlreadySubscribedUseCase;
use App\UseCase\Programmes\UnsubscribeFromProgrammeIfSubscribedUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Items;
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
        private readonly UnsubscribeFromProgrammeIfSubscribedUseCase       $unsubscribeFromProgrammeIfSubscribedUseCase,
        private readonly ListSubscribedProgrammesUseCase                   $listSubscribedProgrammesUseCase,
        private readonly GetProgrammeDetailsUseCase                        $getProgrammeDetailsUseCase,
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

    /**
     * Permet à l'utilisateur connecté de retirer un programme de sa liste de programmes suivis
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/programmes/{programmeName}/unsubscribe',
        name: 'unsubscribe_from_programme',
        methods: ['DELETE']
    )]
    #[OA\PathParameter(
        name: 'programmeName',
        description: 'Le nom du programme duquel l\'utilisateur souhaite se désabonner',
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Le programme a été retiré de la liste des programmes suivis avec succès',
    )]
    public function unsubscribeFromProgramme(Request $request, string $programmeName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $this->unsubscribeFromProgrammeIfSubscribedUseCase->execute($accessToken, $programmeName);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Récupère la liste des programmes auxquels l'utilisateur identifié est inscrit.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/programmes/subscribed',
        name: 'list_subscribed_programmes',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'La liste des programmes auxquels l\'utilisateur est inscrit',
        content: new OA\JsonContent(
            type: 'array',
            items: new Items(
                ref: new Model(type: ProgrammeDto::class)
            )
        )
    )]
    public function listSubscribedProgrammes(Request $request): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $programmes = $this->listSubscribedProgrammesUseCase->execute($accessToken);

        $programmesOutput = [];
        foreach ($programmes as $programme) {
            $programmesOutput[] = new ProgrammeDto($programme->getProperties()->getTitle());
        }

        return $this->json($programmesOutput, Response::HTTP_OK);
    }

    /**
     * Récupère les infos détaillées du programme recherché
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/programmes/{programmeName}',
        name: 'get_programme_details',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Les infos détaillées du programme',
        content: new OA\JsonContent(
            ref: new Model(type: DetailedProgrammeDto::class)
        )
    )]
    public function getProgrammeDetails(Request $request, string $programmeName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $programme = $this->getProgrammeDetailsUseCase->execute($accessToken, $programmeName);

        $modulesOutput = [];
        foreach ($programme['modules'] as $module) {
            $modulesOutput[] = new ModuleDto($module['name']);
        }
        $programmeOutput = new DetailedProgrammeDto(
            $programme['name'],
            $programme['personInCharge'],
            $modulesOutput
        );

        return $this->json($programmeOutput, Response::HTTP_OK);
    }
}
