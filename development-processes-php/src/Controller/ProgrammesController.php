<?php

namespace App\Controller;

use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use App\UseCase\Sheets\GetUserProgrammesSpreadsheetUseCase;
use App\UseCase\Programmes\SubscribeToProgrammeIfNotAlreadySubscribedUseCase;

#[OA\Tag(name: 'Programmes manipulation')]
class ProgrammesController extends AbstractController
{
    public function __construct(
        private readonly GetUserProgrammesSpreadsheetUseCase $getUserProgrammesSpreadsheetUseCase,
        private readonly SubscribeToProgrammeIfNotAlreadySubscribedUseCase $subscribeToProgrammeIfNotAlreadySubscribedUseCase,
    )
    {
    }

    public function subscribeToProgramme(Request $request, string $programmeName): JsonResponse
    {
        $accessToken = $request->headers->get('x-authorization');
        $programmesFile = $this->getUserProgrammesSpreadsheetUseCase->execute($accessToken);

        $this->subscribeToProgrammeIfNotAlreadySubscribedUseCase->execute($accessToken, $programmesFile);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
