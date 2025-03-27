<?php

namespace App\Controller;

use App\Dto\DetailedModuleDto;
use App\Dto\ExerciseDto;
use App\UseCase\Modules\GetModuleDetailsUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Modules manipulation')]
class ModulesController extends AbstractController
{
    public function __construct(
        private readonly GetModuleDetailsUseCase $getModuleDetailsUseCase,
    )
    {
    }

    /**
     * Récupère la liste des programmes auxquels l'utilisateur identifié est inscrit.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/modules/{moduleName}',
        name: 'get_module_details',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Les infos détaillées du module',
        content: new OA\JsonContent(
            ref: new Model(type: DetailedModuleDto::class)
        )
    )]
    public function getModuleDetails(Request $request, string $moduleName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $module = $this->getModuleDetailsUseCase->execute($accessToken, $moduleName);

        $exercicesOutput = [];
        foreach ($module['exercises'] as $exercise) {
            $exercicesOutput[] = new ExerciseDto($exercise['name'], $exercise['progressState']);
        }
        $moduleOutput = new DetailedModuleDto(
            $module['name'],
            $module['image'],
            $exercicesOutput
        );

        return $this->json($moduleOutput, Response::HTTP_OK);
    }
}
