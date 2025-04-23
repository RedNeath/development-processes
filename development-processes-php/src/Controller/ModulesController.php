<?php

namespace App\Controller;

use App\Dto\DetailedModuleDto;
use App\Dto\ExerciseDto;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\UseCase\Exercises\GetExerciseDetailsUseCase;
use App\UseCase\Modules\GetModuleDetailsUseCase;
use DateMalformedStringException;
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

#[OA\Tag(name: 'Modules manipulation')]
class ModulesController extends AbstractController
{
    public function __construct(
        private readonly GetModuleDetailsUseCase   $getModuleDetailsUseCase,
        private readonly GetExerciseDetailsUseCase $getExerciseDetailsUseCase,
    )
    {
    }

    /**
     * Récupère les infos détaillées du module recherché.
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
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'L\'authentification a échoué'
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Fichier non-trouvé'
    )]
    #[OA\Response(
        response: Response::HTTP_INTERNAL_SERVER_ERROR,
        description: 'La configuration est incorrecte'
    )]
    public function getModuleDetails(Request $request, string $moduleName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');

            $module = $this->getModuleDetailsUseCase->execute($accessToken, $moduleName);

            $exercicesOutput = [];
            foreach ($module['exercises'] as $exerciseData) {
                $exercise = $this->getExerciseDetailsUseCase->execute($accessToken, $exerciseData['name']);
                $exercicesOutput[] = new ExerciseDto(
                    $exercise['title'],
                    $exercise['progressState'],
                    $exercise['theoreticalStartDate'],
                    $exercise['theoreticalEndDate']
                );
            }
            $moduleOutput = new DetailedModuleDto(
                $module['name'],
                $module['image'],
                $exercicesOutput
            );

            return $this->json($moduleOutput, Response::HTTP_OK);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        } catch (UninitialisedAppSpaceException|UninitialisedPupilSpaceException|Exception|\Google\Exception|DateMalformedStringException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
    }
}
