<?php
declare(strict_types=1);

namespace App\Domain\User\Form;

use App\Domain\User\Input\CreateInput;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PasswordStrength;

final class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login', TextType::class, [
                'label' => 'Login',
                'attr' => ['class' => 'input input-bordered w-full'],
                'row_attr' => ['class' => 'form-control mb-4'],
                'label_attr' => ['class' => 'label-text mb-1'],
                'constraints' => [
                    new NotBlank
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['class' => 'input input-bordered w-full'],
                'row_attr' => ['class' => 'form-control mb-4'],
                'label_attr' => ['class' => 'label-text mb-1'],
                'constraints' => [
                    new Email,
                ]
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Mot de passe',
                'attr' => ['class' => 'input input-bordered w-full'],
                'row_attr' => ['class' => 'form-control mb-4'],
                'label_attr' => ['class' => 'label-text mb-1'],
                'constraints' => [
                    new NotBlank,
                    new PasswordStrength,
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreateInput::class,
        ]);
    }
}
