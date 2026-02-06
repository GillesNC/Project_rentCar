<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'form-control my-3', 'placeholder' => 'Email'],
                'label' => 'Email',
            ])
            ->add('firstname', TextType::class, [
                'attr' => ['class' => 'form-control my-3'],
                'label' => 'Firstname',
            ])
            ->add('lastname', TextType::class, [
                'attr' => ['class' => 'form-control my-3'],
                'label' => 'Lastname',
            ])

            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password',
                    'class' => 'form-control my-3',
                    'placeholder' => 'Password'],
                'label' => 'Password',
            ])
            ->add('active', CheckboxType::class, [
                'label' => 'Active or deactivate your account',
                'attr' => ['class' => 'form-check-input my-3'],
                'required' => true,
            ])
            ->add('phone', TextType::class, [
                'attr' => ['class' => 'form-control my-3'],
                'label' => 'Phone',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
