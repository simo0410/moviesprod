<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Metadata\Api\Requirements;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/category')]

final class CategoryController extends AbstractController
{
    //Méthode index
    #[Route('/', name: 'app_category_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $categories = $em->getRepository(Category::class)->findAll();
        return $this->render('category/index.html.twig', [
            'categories' => $categories,
            'title' => 'Liste des categories',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_category_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();   //objet vide
        $form = $this->createForm(CategoryType::class, $category);   //créer le formulaire et le lier à l'objet vide
        $form->handleRequest($request);  //lire les données envoyés s'il y en a

        if($form->isSubmitted() && $form->isValid()) {   //envoyé et correct 
            $em->persist($category);    //préparer
            $em->flush();               //insert into categories en base 

            $this->addFlash('success', 'Catégorie ajoutée !');

            return $this->redirectToRoute('app_category_index');  //retour à la liste
        }

        return $this->render('category/new.html.twig', [    //sinon : afficher le formulaire
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_category_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
   {
        //On cherche la catégorie existante(Catgory c'est l'entité => les données)
        $category = $em->getRepository(Category::class)->find($id);

        if(!$category) {
            throw $this->createNotFoundException('Aucune catégorie trouvée !');
        }

        //On crée le formulaire lié à cette catégorie (CategoryType c'est le formulaire => les champs)
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            //Pas de persist(), l'objet est déjà connu de Doctrine
            $em->flush();

            $this->addFlash('success', 'Catégorie modifiée !');
            return $this->redirectToRoute('app_category_index');
        }

        //on envoie aussi la catégorie
        return $this->render('category/edit.html.twig', [
            'form' => $form,
            'category' => $category,
        ]);
   }

   //Méthode delete
   #[Route('/{id}/delete', name: 'app_category_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
   public function delete(int $id, Request $request, EntityManagerInterface $em): Response
   {
        $category = $em->getRepository(Category::class)->find($id);

        if(!$category) {
            throw $this->createNotFoundException('Aucune catégorie trouvée !');
        }

        if($category->getFilms()->count() > 0) {
            $this->addFlash('error', 'Impossible de supprimer : cette categorie contient ' . $category->getFilms()->count() . ' film(s).');

            return $this->redirectToRoute('app_category_show', ['id' => $category->getId()]);
        }

        //Le jeton envoyé par le formulaire est-il le bon ?
        if($this->isCsrfTokenValid('delete' . $category->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($category);  //préparer la suppression
            $em->flush();            //Delete en base

            $this->addFlash('success', 'Categorie suupprimée !');
        }

        return $this->redirectToRoute('app_category_index');
   }

    //Méthode show
    #[Route('/{id}', name: 'app_category_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
       // dd($id);
        $category = $em->getRepository(Category::class)->find($id);
        if(!$category) {
            throw $this->createNotFoundException('Aucune categorie trouvée !');
        }
        return $this->render('category/show.html.twig', [
            'category' => $category,
            
        ]);
    }
}
