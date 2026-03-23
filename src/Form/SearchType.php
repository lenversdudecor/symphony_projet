<?php
namespace App\Form;

use App\Classe\Search;
use App\Entity\Category;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class SearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            // Ajout du champ "string" de type TextType
            ->add('string', TextType::class, [
                'label' => false,
                'required' => false,
                'attr' => [
                    'placeholder' => "Votre recherche ...",
                    'class' => 'form-control-sm'
                ]
            ])
            // Ajout du champ "categories" de type EntityType qui permet de sélectionner une ou plusieurs catégories
            ->add('categories', EntityType::class, [
                'label' => false,
                'required' => false,
                'class' => Category::class,
                'multiple' => true,
                'expanded' => true

            ])
            // Ajout du bouton de validation du formulaire
            ->add('submit', SubmitType::class, [
                'label' => 'Filtrer',
                'attr' => [
                    'class' => 'btn-block btn-info'
                ]
            ]);
    }

    // Configuration des options par défaut du formulaire
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Search::class, // Classe utilisée pour stocker les données de recherche
            'csrf_protection' => false // Désactivation de la protection CSRF
        ]);
    }

    // Retourne une chaîne vide pour le préfixe du formulaire
    public function getBlockPrefix()
    {
        return '';
    }
}
