<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotNull;

/**Formulaire d'ajout et/ou de modification d'un événement*/
class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Contraintes de l'upload de l'affiche pour le poid et type de fichier
        $afficheConstraints = [
            new File(
                maxSize: '2M',
                mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                maxSizeMessage: 'evenement.affiche.max_size',
                mimeTypesMessage: 'evenement.affiche.mime_types',
            ),
        ];
        // L'affiche n'est obligatoire qu'à la création
        if ($options['is_new']) {
            $afficheConstraints[] = new NotNull(message: 'evenement.affiche.not_null');
        }

        $builder
            ->add('titre', TextType::class, ['label' => 'form.titre'])
            ->add('description', TextareaType::class, ['label' => 'form.description', 'required' => false])
            ->add('date', DateTimeType::class, ['label' => 'form.date', 'widget' => 'single_text'])
            ->add('lieu', TextType::class, ['label' => 'form.lieu'])
            ->add('nbPlaces', IntegerType::class, ['label' => 'form.nb_places', 'attr' => ['min' => 1]])
            ->add('prix', MoneyType::class, ['label' => 'form.prix', 'currency' => 'EUR'])
            ->add('categorie', EntityType::class, [
                'label' => 'form.categorie',
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => 'form.categorie_placeholder',
            ])
            // Champ non mappé
            ->add('afficheFile', FileType::class, [
                'label' => 'form.affiche',
                'mapped' => false,
                'required' => $options['is_new'],
                'constraints' => $afficheConstraints,
                'attr' => ['accept' => 'image/jpeg,image/png,image/webp'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
            // true à la création 
            'is_new' => false,
        ]);
        $resolver->setAllowedTypes('is_new', 'bool');
    }
}
