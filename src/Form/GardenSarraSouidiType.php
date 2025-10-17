<?php

namespace App\Form;

use App\Entity\GardenSarraSouidi;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GardenSarraSouidiType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du Jardin'
            ])
            ->add('location', TextType::class, [
                'label' => 'Localisation'
            ])
            ->add('status', CheckboxType::class, [
                'label' => 'Ouvert ?',
                'required' => false
            ])
            ->add('visitDate', DateType::class, [
                'label' => 'Date de visite',
                'widget' => 'single_text'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GardenSarraSouidi::class,
        ]);
    }
}
