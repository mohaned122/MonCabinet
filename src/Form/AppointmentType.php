<?php

namespace App\Form;

use App\Entity\Appointment;
use App\Entity\Doctor;
use App\Entity\Patient;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startAt', null, [
                'label' => 'Date et heure',
                'widget' => 'single_text',
            ])
            ->add('duration', null, [
                'label' => 'Durée (minutes)',
                'required' => false,
                'empty_data' => '30',
                'attr' => [
                    'min' => 1,
                ],
            ])
            ->add('doctor', EntityType::class, [
                'class' => Doctor::class,
                'choice_label' => 'name',
                'placeholder' => 'Sélectionner un médecin',
            ])
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'choice_label' => static function (Patient $patient): string {
                    $label = trim($patient->getFirstname() . ' ' . ($patient->getLastname() ?? ''));

                    return $label !== '' ? $label : (string) $patient->getId();
                },
                'placeholder' => 'Sélectionner un patient',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
        ]);
    }
}
