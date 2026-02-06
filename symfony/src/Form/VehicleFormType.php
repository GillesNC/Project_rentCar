<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Vehicle;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VehicleFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('brand', ChoiceType::class, [
                'label' => 'Brand',
                'attr' => ['class' => 'w-100 form-select my-3'],
                'choices' => [
                    'Peugeot' => 'Peugeot',
                    'Renault' => 'Renault',
                    'Citroën' => 'Citroën',
                    'Audi' => 'Audi',
                    'Opel' => 'Opel',
                    'BMW' => 'BMW',
                    'Toyota' => 'Toyota',
                    'Volvo' => 'Volvo',
                    'Skoda' => 'Skoda',
                    'Mini' => 'Mini',
                    'Cupra' => 'Cupra',
                    'Mercedes' => 'Mercedes',
                ]
            ])
            ->add('model', TextType::class, [
                'label' => 'The model',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('year', TextType::class, [
                'label' => 'The year',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('registrationNumber', TextType::class, [
                'label' => 'The registration number',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('mileage', IntegerType::class, [
                'label' => 'The mileage',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('pricePerDay', NumberType::class, [
                'label' => 'The price per day',
                'attr' => ['class' => 'form-control my-3'],
            ] )
            ->add('description', TextareaType::class, [
                'label' => 'The description',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('fuelType', ChoiceType::class, [
                'label' => 'The fuel type',
                'attr' => ['class' => 'form-select my-3'],
                'choices' => [
                    'Gasoline' => 'Gasoline',
                    'Diesel' => 'Diesel',
                    'Hybrid' => 'Hybrid',
                    'Electric' => 'Electric',
                ]
            ])
            ->add('transmission', ChoiceType::class, [
                'label' => 'The transmission',
                'attr' => ['class' => 'form-select my-3'],
                'choices' => [
                    'Automatic' => 'Automatic',
                    'Manual' => 'Manual',
                ]
            ])
            ->add('seats', IntegerType::class, [
                'label' => 'The seats',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('category', EntityType::class, [
                'label' => 'Category',
                'class' => Category::class,
                'choice_label' => 'name',
                'attr' => ['class' => 'form-select my-3'],
                'placeholder' => 'Choose a category',
                'required' => false,
            ])
            ->add('isAvailable', CheckboxType::class, [
                'label' => 'Is available',
                'attr' => ['class' => 'form-check-input my-3'],
                'required' => false,
            ])
            ->add('images', TextType::class, [
                'label' => 'Url Images',
                'attr' => ['class' => 'form-control my-3'],
            ])
            ->add('createdAt', DateType::class, [
                'label' => 'Created at',
                'attr' => ['class' => 'form-control my-3'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Vehicle::class,
        ]);
    }
}
