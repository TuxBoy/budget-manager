<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Environment;

#[Route('/', name: 'app_home', methods: ['GET'])]
final readonly class HomeController
{
    public function __construct(
        private Environment $environment,
        private UrlGeneratorInterface $urlGenerator
    ) {
    }

    public function __invoke(): Response
    {
        return new Response($this->environment->render('home.html.twig'));
    }
}
