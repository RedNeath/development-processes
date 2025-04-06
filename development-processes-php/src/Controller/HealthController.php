<?php

namespace App\Controller;

use App\Dto\HealthDto;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Health')]
class HealthController extends AbstractController
{
    public function __construct(
        private readonly MailerInterface $mailer,
    )
    {
    }

    /**
     * Returns the server's health state.
     */
    #[Route('/api/health', name: 'app_health', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Server health',
        content: new OA\JsonContent(ref: new Model(type: HealthDto::class))
    )]
    public function getHealth(): JsonResponse
    {
        return $this->json(new HealthDto('Welcome to your new controller!', 'src/Controller/HealthController.php'));
    }

    /**
     * Sends a health report to the maintainer by email.
     */
    #[Route('/api/health-report', name: 'app_health_report', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Email was sent to the maintainer'
    )]
    public function sendHealthReport(): Response
    {
        $health = new HealthDto('Welcome to your new controller!', 'src/Controller/HealthController.php');
        $email = (new Email())
            ->from('server@development-processes-web.org')
            ->to('maintainer@development-processes-web.org')
            ->subject('SERVER HEALTH REPORT')
            ->html("<table><tbody><tr><td>Message</td><td>{$health->message}</td></tr><tr><td>Path</td><td>{$health->path}</td></tr></tbody></table>");

        $this->mailer->send($email);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
