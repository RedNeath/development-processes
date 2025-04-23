<?php

namespace App\Controller;

use App\Dto\CommentDto;
use App\Dto\DetailedExerciseDto;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\Exception\UninitialisedAppSpaceException;
use App\Exception\UninitialisedPupilSpaceException;
use App\UseCase\Exercises\CommentExerciseUseCase;
use App\UseCase\Exercises\CompleteExerciseUseCase;
use App\UseCase\Exercises\GetExerciseDetailsUseCase;
use App\UseCase\Exercises\StartExerciseUseCase;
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

#[OA\Tag(name: 'Exercises manipulation')]
class ExercisesController extends AbstractController
{
    public function __construct(
        private readonly GetExerciseDetailsUseCase $getExerciseDetailsUseCase,
        private readonly StartExerciseUseCase      $startExerciseUseCase,
        private readonly CompleteExerciseUseCase   $completeExerciseUseCase,
        private readonly CommentExerciseUseCase    $commentExerciseUseCase,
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
        description: 'La configuration ou le format des données sont incorrects'
    )]
    public function getExerciseDetails(Request $request, string $exerciseName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');

            $exercise = $this->getExerciseDetailsUseCase->execute($accessToken, $exerciseName);

            $commentsOutput = [];
            foreach ($exercise['comments'] as $commentData) {
                $commentsOutput[] = new CommentDto($commentData['author'], $commentData['comment']);
            }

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
                $exercise['type'],
                $commentsOutput,
            );

            return $this->json($exerciseOutput, Response::HTTP_OK);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        } catch (UninitialisedAppSpaceException|DateMalformedStringException|Exception|\Google\Exception|UninitialisedPupilSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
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
    public function startExercise(Request $request, string $exerciseName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');

            $this->startExerciseUseCase->execute($accessToken, $exerciseName);

            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        } catch (UninitialisedAppSpaceException|Exception|\Google\Exception|UninitialisedPupilSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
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
    public function completeExercise(Request $request, string $exerciseName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');

            $this->completeExerciseUseCase->execute($accessToken, $exerciseName);

            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        } catch (UninitialisedAppSpaceException|Exception|\Google\Exception|UninitialisedPupilSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
    }

    /**
     * Ajoute un commentaire à l'exercice nommé
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/exercises/{exerciseName}/add-comment',
        name: 'comment_exercise',
        methods: ['POST']
    )]
    #[OA\RequestBody(
        description: 'Les données du commentaire à ajouter',
        content: new Model(type: CommentDto::class)
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Le commentaire a bien été ajouté à l\'exercice'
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
    public function addCommentToExercise(Request $request, string $exerciseName): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $comment = json_decode($request->getContent(), true);

            $this->commentExerciseUseCase->execute($accessToken, $exerciseName, $comment);

            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        } catch (UninitialisedAppSpaceException|Exception|\Google\Exception|UninitialisedPupilSpaceException $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        }
    }
}
