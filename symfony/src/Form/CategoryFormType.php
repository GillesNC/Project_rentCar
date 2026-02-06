<?php

namespace App\Form;

use App\Entity\Category;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CategoryFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', ChoiceType::class, [
                'attr' => ['class' => 'form-select mb-3'],
                'label' => 'Category name',
                'choices' => [
                    'Citadine' => 'Citadine',
                    'SUV' => 'SUV',
                    'Berline' => 'Berline',
                    'Sport' => 'Sport',
                ]
            ])
            ->add('description', TextAreaType::class, [
                'attr' => ['class' => 'form-control mb-3'],
                'label' => 'Category description',
            ])
            ->add('slug', TextType::class, [
                'attr' => ['class' => 'form-control mb-3'],
                'label' => 'Category slug',
            ])
            ->add('icon', TextType::class, [
                'attr' => ['class' => 'form-control mb-3'],
                'label' => 'Category icon',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Category::class,
        ]);
    }
}
