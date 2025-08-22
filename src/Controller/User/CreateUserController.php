<?php

declare(strict_types=1);

namespace App\Controller\User;

use App\Domain\User\Form\UserType;
use App\Domain\User\Input\CreateInput;
use App\Domain\User\UseCase\Create;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/users', name: 'app_user_create', methods: ['POST', 'GET'])]
final class CreateUserController extends AbstractController
{
    public function __invoke(Request $request, Create $useCase): Response
    {
        $form = $this->createForm(UserType::class)->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $createInput = $form->getData();
            try {
                $useCase($createInput);

                $this->addFlash('success', 'User created successfully');

                return $this->redirectToRoute('app_home');
            } catch (\InvalidArgumentException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('users/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
