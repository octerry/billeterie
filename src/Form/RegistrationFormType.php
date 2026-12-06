<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire d'inscription d'un nouvel utilisateur.
 * La date d'inscription et les rôles ne sont pas dans le formulaire : ils sont gérés automatiquement.
 * Les labels et les messages d'erreur sont des clés de traduction (messages / validators).
 */
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'form.nom'])
            ->add('prenom', TextType::class, ['label' => 'form.prenom'])
            ->add('email', EmailType::class, ['label' => 'form.email'])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'form.password',
                // Non mappé : le mot de passe est haché dans le contrôleur avant d'être enregistré
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(message: 'utilisateur.password.not_blank'),
                    // 4096 : longueur maximale autorisée par Symfony pour des raisons de sécurité
                    new Length(min: 6, max: 4096, minMessage: 'utilisateur.password.min_length'),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'form.agree_terms',
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: 'utilisateur.agree_terms.is_true'),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
