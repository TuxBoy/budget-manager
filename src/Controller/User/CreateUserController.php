<?php

declare(strict_types=1);

namespace App\Controller\User;

use App\Domain\User\Input\CreateInput;
use App\Domain\User\UseCase\Create;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/users', name: 'app_user_create', methods: ['POST'])]
final class CreateUserController extends AbstractController
{
    public function __invoke(Request $request, Create $useCase): Response
    {
        $useCase(new CreateInput(...$request->request->all()));

        return $this->render('users/create.html.twig');
    }
}
