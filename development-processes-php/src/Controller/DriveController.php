<?php

namespace App\Controller;

use App\Dto\FileMetadataDto;

use App\UseCase\Drive\ResolvePathUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Service\DriveService;
use OpenApi\Attributes as OA;

class DriveController extends AbstractController
{
    public function __construct(
        private readonly ResolvePathUseCase  $resolvePathUseCase,
    )
    {
    }

    /**
     * Résout un chemin Google Drive vers les métadonnées du fichier
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/drive/resolve-path/{path}',
        name: 'google_drive_resolve_path',
        requirements: ["path" => ".+"],
        methods: ['GET']
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Métadonnées du fichier/dossier',
        content: new OA\JsonContent(
            ref: new Model(type: FileMetadataDto::class)
        )
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Ressource non trouvée'
    )]
    public function resolvePath(Request $request,string $path): JsonResponse
    {
        try {
            $accessToken = $request->headers->get('x-authorization');
            $fileInfo = $this->resolvePathUseCase->execute($path,$accessToken);

            if (!$fileInfo) {
                return $this->json(
                    ['error' => 'Resource not found'],
                    Response::HTTP_NOT_FOUND
                );
            }

            return $this->json([
                'id' => $fileInfo['id'],
                'name' => $fileInfo['name'],
                'type' => $fileInfo['type']
            ]);

        } catch (\Google\Service\Exception $e) {
            return $this->handleGoogleApiError($e);
        } catch (\InvalidArgumentException $e) {
            return $this->json(
                ['error' => $e->getMessage()],
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    private function handleGoogleApiError(\Google\Service\Exception $e): JsonResponse
    {
        $error = json_decode($e->getMessage(), true);
        $statusCode = $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;

        return $this->json([
            'error' => [
                'code' => $error['error']['code'] ?? $statusCode,
                'message' => $error['error']['message'] ?? 'Google API Error',
                'errors' => $error['error']['errors'] ?? []
            ]
        ], $statusCode);
    }
}
