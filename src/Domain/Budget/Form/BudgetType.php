<?php
declare(strict_types=1);

namespace App\Domain\Budget\Form;

use App\Domain\Budget\Input\AddBudgetInput;
use App\Domain\User\Input\CreateInput;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class BudgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('baseSalary', TextType::class, [
                'label' => 'Salaire de base',
                'attr' => ['class' => 'input input-bordered w-full'],
            ])
            ->add('paymentAt', IntegerType::class, [
                'label' => 'Date de paiement',
                'attr' => [
                    'min' => 1,
                    'max' => 31,
                    'class' => 'input input-bordered w-full',
                ],
            ])
            ->add('expenses', CollectionType::class, [
                'entry_type' => ExpenseType::class,
                'label' => 'Dépenses',
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'attr' => ['class' => 'space-y-2'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AddBudgetInput::class,
        ]);
    }
}
