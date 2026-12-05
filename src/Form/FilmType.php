<?php

namespace App\Form;

use App\Entity\Artist;
use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Film;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null, [
                'empty_data' => '' ,
            ])
            ->add('description')
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'label' => 'catégorie',
                'choice_label' => 'nom',
                'placeholder' => '-- Choisir une catégorie --',
            ])
            ->add('artists', EntityType::class, [
                'class' => Artist::class,
                'label' => 'Artistes',
                'choice_label' => fn (Artist $artist) => $artist->getFirstname() . ' ' . $artist->getLastname(),
                'multiple' => true,
                'expanded' => true,
            ])

            ->add('director', EntityType::class, [
                'class' => Director::class,
                'label' => 'Réalisateur',
                'choice_label' => 'lastname',
                'placeholder' => 'Réalisateur inconnu',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}
