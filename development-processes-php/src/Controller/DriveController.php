<?php

namespace App\Controller;

use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\UseCase\Drive\CreateConfigurationWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateExercisesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateModulesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateProfilesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreateProgrammesWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\CreatePupilsDirectoryIfNotExistsUseCase;
use App\UseCase\Drive\CreateTranslationsWithSampleIfNotExistsUseCase;
use App\UseCase\Drive\ListRootFilesUseCase;
use Google\Exception;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag('Google drive manipulation')]
class DriveController extends AbstractController
{
    public function __construct(
        private readonly ListRootFilesUseCase                            $listRootFilesUseCase,
        private readonly CreateProgrammesWithSampleIfNotExistsUseCase    $createProgrammesWithSampleIfNotExistsUseCase,
        private readonly CreateModulesWithSampleIfNotExistsUseCase       $createModulesWithSampleIfNotExistsUseCase,
        private readonly CreateExercisesWithSampleIfNotExistsUseCase     $createExercisesWithSampleIfNotExistsUseCase,
        private readonly CreateProfilesWithSampleIfNotExistsUseCase      $createProfilesWithSampleIfNotExistsUseCase,
        private readonly CreateTranslationsWithSampleIfNotExistsUseCase  $createTranslationsWithSampleIfNotExistsUseCase,
        private readonly CreateConfigurationWithSampleIfNotExistsUseCase $createConfigurationWithSampleIfNotExistsUseCase,
        private readonly CreatePupilsDirectoryIfNotExistsUseCase         $createPupilsDirectoryIfNotExistsUseCase,
    )
    {
    }

    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/drive/list-root-files',
        name: 'google_drive_list_root_files',
        methods: ['GET']
    )]
    public function listRootFiles(Request $request): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $rootDirectoryFiles = $this->listRootFilesUseCase->execute($accessToken);

            return $this->json($rootDirectoryFiles, status: Response::HTTP_OK);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (\Google\Service\Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, previous: $e);
        }
    }

    /**
     * Initialise l'espace pour l'appli dans le drive au lien donné dans la
     * configuration de l'application.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/drive/initialise-app-space',
        name: 'google_drive_initialise_app_space',
        methods: ['POST']
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'L\'initialisation de l\'application s\'est terminée avec succès'
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'La création des fichiers n\'a pas pu aboutir'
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
        description: 'La configuration d\'authentification est incorrecte'
    )]
    public function initialiseAppSpace(Request $request): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $rootDirectoryFiles = $this->listRootFilesUseCase->execute($accessToken);

            $this->createProgrammesWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createModulesWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createExercisesWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createProfilesWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createTranslationsWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createConfigurationWithSampleIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);
            $this->createPupilsDirectoryIfNotExistsUseCase->execute($accessToken, $rootDirectoryFiles);

            return $this->json(null, status: Response::HTTP_NO_CONTENT);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (\Google\Service\Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }
    }
}
