<?php

namespace App\Controller;

use App\Dto\DetailedExerciseDto;
use App\UseCase\Exercises\CompleteExerciseUseCase;
use App\UseCase\Exercises\GetExerciseDetailsUseCase;
use App\UseCase\Exercises\StartExerciseUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Exercises manipulation')]
class ExercisesController extends AbstractController
{
    public function __construct(
        private readonly GetExerciseDetailsUseCase $getExerciseDetailsUseCase,
        private readonly StartExerciseUseCase      $startExerciseUseCase,
        private readonly CompleteExerciseUseCase   $completeExerciseUseCase,
    )
    {
    }

    /**
     * Récupère les infos détaillées de l'exercice recherché.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/exercises/{exerciseName}',
        name: 'get_exercise_details',
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Les infos détaillées de l\'exercice',
        content: new OA\JsonContent(
            ref: new Model(type: DetailedExerciseDto::class)
        )
    )]
    public function getExerciseDetails(Request $request, string $exerciseName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $exercise = $this->getExerciseDetailsUseCase->execute($accessToken, $exerciseName);

        // On ne gère pas les commentaires pour l'instant.
        $exerciseOutput = new DetailedExerciseDto(
            $exercise['title'],
            $exercise['description'],
            $exercise['parentModule'],
            $exercise['duration'],
            $exercise['resourceLink'],
            $exercise['progressState'],
            $exercise['theoreticalStartDate'],
            $exercise['theoreticalEndDate'],
            $exercise['practicalStartDate'],
            $exercise['practicalEndDate'],
            $exercise['type']
        );

        return $this->json($exerciseOutput, Response::HTTP_OK);
    }

    /**
     * Change l'état de l'exercice pour "In progress"
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/exercises/{exerciseName}/start',
        name: 'start_exercise',
        methods: ['PATCH']
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'L\'exercice a bien été commencé'
    )]
    public function startExercise(Request $request, string $exerciseName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $this->startExerciseUseCase->execute($accessToken, $exerciseName);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Change l'état de l'exercice pour "Completed"
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/exercises/{exerciseName}/complete',
        name: 'complete_exercise',
        methods: ['PATCH']
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'L\'exercice a bien été terminé'
    )]
    public function completeExercise(Request $request, string $exerciseName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');

        $this->completeExerciseUseCase->execute($accessToken, $exerciseName);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
