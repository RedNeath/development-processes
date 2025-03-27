<?php

namespace App\Controller;

use App\Dto\Sheets\SheetDto;
use App\Exception\Authentication\UnvalidatedAccessToken;
use App\Exception\NullPointerException;
use App\Exception\SpreadsheetNotFoundException;
use App\UseCase\Sheets\ReadSpreadsheetUseCase;
use App\UseCase\Sheets\WriteInSpreadsheetUseCase;
use Google\Exception;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Items;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag(name: 'Google sheets manipulation')]
class SpreadsheetsController extends AbstractController
{
    public function __construct(
        private readonly ReadSpreadsheetUseCase    $readSpreadsheetUseCase,
        private readonly WriteInSpreadsheetUseCase $writeInSpreadsheetUseCase
    )
    {
    }

    /**
     * Lit les données d'un fichier Google Sheets.
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/sheets/read-spreadsheet/',
        name: 'google_sheets_read_spreadsheet',
        methods: ['GET']
    )]
    #[OA\QueryParameter(
        name: 'spreadsheet_url',
        description: 'L\'url de partage du fichier Google Sheets',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Métadonnées du fichier/dossier',
        content: new OA\JsonContent(
            type: 'array',
            items: new Items(
                ref: new Model(type: SheetDto::class)
            )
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
        description: 'La configuration d\'authentification est incorrecte'
    )]
    public function readSpreadsheet(Request $request): JsonResponse
    {
        try {
            $spreadsheetUrl = $request->query->get('spreadsheet_url');
            $accessToken = $request->headers->get('x-authorization');
            $spreadsheetData = $this->readSpreadsheetUseCase->execute($spreadsheetUrl, $accessToken);

            $sheets = [];
            foreach ($spreadsheetData as $sheetName => $sheetData) {
                $sheet = new SheetDto(
                    $sheetName,
                    $sheetData['range'],
                    $sheetData['data']
                );

                $sheets[] = $sheet;
            }

            return $this->json($sheets, Response::HTTP_OK);
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (NullPointerException|UnvalidatedAccessToken $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }
    }

    /**
     * Écrit des données dans un fichier Google Sheets
     */
    #[Security(name: 'Bearer')]
    #[Route(
        path: '/api/sheets/write-in-spreadsheet/',
        name: 'google_sheets_write_in_spreadsheet',
        methods: ['PATCH']
    )]
    #[OA\QueryParameter(
        name: 'spreadsheet_url',
        description: 'L\'url de partage du fichier Google Sheets',
        required: true,
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\RequestBody(
        description: 'Les données de la feuille dans laquelle on écrit',
        content: new Model(type: SheetDto::class)
    )]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Écriture réussie'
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
    public function writeDataInSpreadsheet(Request $request): JsonResponse
    {
        try {
            $spreadsheetUrl = $request->query->get('spreadsheet_url');
            $accessToken = $request->headers->get('x-authorization');
            $body = json_decode($request->getContent(), true);
            $sheet = new SheetDto($body['name'], $body['range'], $body['data']);

            $this->writeInSpreadsheetUseCase->execute(
                $spreadsheetUrl,
                $sheet->name,
                $sheet->range,
                $sheet->data,
                $accessToken
            );

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        } catch (Exception $e) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, previous: $e);
        } catch (UnvalidatedAccessToken|NullPointerException $e) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, previous: $e);
        } catch (SpreadsheetNotFoundException $e) {
            throw new HttpException(Response::HTTP_NOT_FOUND, previous: $e);
        }
    }
}
