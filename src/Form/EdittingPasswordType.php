<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire de changement de mot de passe (page Mon compte).
 * Il n'est lié à aucune entité : le mot de passe saisi est haché dans le contrôleur.
 */
class EdittingPasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Le mot de passe est saisi deux fois pour éviter les fautes de frappe
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'invalid_message' => 'utilisateur.password.mismatch',
                'first_options' => ['label' => 'form.new_password', 'attr' => ['autocomplete' => 'new-password']],
                'second_options' => ['label' => 'form.confirm_password', 'attr' => ['autocomplete' => 'new-password']],
                'constraints' => [
                    new NotBlank(message: 'utilisateur.password.not_blank'),
                    // 4096 : longueur maximale autorisée par Symfony pour des raisons de sécurité
                    new Length(min: 6, max: 4096, minMessage: 'utilisateur.password.min_length'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}
