<?php

namespace App\Controller;

use App\UseCase\Drive\ListRootFilesUseCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use OpenApi\Attributes as OA;
use Nelmio\ApiDocBundle\Attribute\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag('Google drive manipulation')]
class DriveController extends AbstractController
{
    public function __construct(
        private readonly ListRootFilesUseCase $listRootFilesUseCase
    ) {}

    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/drive/list-root-files',
        name:'google_drive_list_root_files',
        methods: ['GET']
    )]
    public function listRootFiles(Request $request): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $rootDirectoryFiles = $this->listRootFilesUseCase->execute($accessToken);

            return $this->json($rootDirectoryFiles, status: Response::HTTP_OK);
        } catch (\Exception $e) {
            dump($e);
        }
    }
}
