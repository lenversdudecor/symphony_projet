<?php

namespace App\Controller;

use App\Classe\Search;
use App\Entity\Product;
use App\Form\SearchType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class ProductController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    // Route qui affiche la liste des produits
    #[Route('/product', name: 'app_product')]
    public function index(Request $request)
    {
        // On crée une instance de la classe Search qui va contenir les données de la recherche
        $search = new Search();

        // On crée un formulaire de recherche en utilisant la classe SearchType et l'instance de la classe Search
        $form = $this->createForm(SearchType::class, $search);

        // On traite le formulaire de recherche s'il a été soumis
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // On récupère les produits correspondant à la recherche
            $products = $this->entityManager->getRepository(Product::class)->findWithSearch($search);
        } else {
            // On récupère tous les produits
            $products = $this->entityManager->getRepository(Product::class)->findAll();
        }

        // On affiche la liste des produits en utilisant le template "product/index.html.twig"
        return $this->render('product/index.html.twig', [
            'products' => $products,
            'form' => $form->createView() // On passe la vue du formulaire à la vue
        ]);
    }

    // Route qui affiche le détail d'un produit en fonction de son slug
    #[Route('/product/{slug}', name: 'app_product_show')]
    public function show($slug): Response
    {
        // On récupère le produit correspondant au slug
        $product = $this->entityManager->getRepository(Product::class)->findOneBySlug($slug);

        // Si le produit n'existe pas, on redirige vers la liste des produits
        if (!$product) {
            return $this->redirectToRoute('app_product');
        }

        // On affiche le détail du produit en utilisant le template "product/show.html.twig"
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}