<?php
declare(strict_types=1);

namespace App\Controller\Budget;

use App\Domain\Budget\Form\BudgetType;
use App\Domain\Budget\Input\AddBudgetInput;
use App\Domain\Budget\UseCase\AddBudget;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/budgets', name: 'app_budget_add', methods: ['GET', 'POST'])]
final class AddBudgetController extends AbstractController
{
    public function __invoke(Request $request, AddBudget $useCase): Response
    {
        $form = $this->createForm(BudgetType::class)->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var AddBudgetInput $addBudgetInput */
            $addBudgetInput = $form->getData();


            $useCase($addBudgetInput);
            $this->addFlash('success', 'Budget créé avec succès ✅');

            return $this->redirectToRoute('budget_create');
        }

        return $this->render('budgets/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
