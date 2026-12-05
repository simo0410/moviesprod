<?php

namespace App\Controller;

use App\Entity\Director;
use App\Form\DirectorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/director')]
final class DirectorController extends AbstractController
{
    //Méthode index
    #[Route('/', name: 'app_director_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $directors = $em->getRepository(Director::class)->findAll();
        return $this->render('director/index.html.twig', [
            'directors' => $directors,
            'title' => 'Liste des réalisateurs',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_director_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $director = new Director();
        $form = $this->createForm(DirectorType::class, $director);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($director);
            $em->flush();

            $this->addFlash('success', 'Réalisateur ajouté !');

            return $this->redirectToRoute('app_director_index');
        }

        return $this->render('director/new.html.twig', [
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_director_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $director = $em->getRepository(Director::class)->find($id);

        if(!$director){
            throw $this->createNotFoundException('Aucun réalisateur trouvé !');
        }

        $form = $this->createForm(DirectorType::class, $director);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $em->flush();

            $this->addFlash('success', 'Réalisateur modifié !');
            return $this->redirectToRoute('app_director_index');
        }

        return $this->render('director/edit.html.twig', [
            'form' => $form,
            'director' => $director,
        ]);
    }

    //Méthode delete
    #[Route('/{id}/delete', name: 'app_director_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $director = $em->getRepository(Director::class)->find($id);

        if(!$director){
            throw $this->createNotFoundException('Aucun réalisateur trouvé !');
        }

        if($this->isCsrfTokenValid('delete' . $director->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($director);
            $em->flush();

            $this->addFlash('success', 'Réalisateur supprimé !');
        } else {
            $this->addFlash('error', 'Jeton invalide, suppression annulée !');
        }

        return $this->redirectToRoute('app_director_index');
    }

    //Méthode show
    #[Route('/{id}', name: 'app_director_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $director = $em->getRepository(Director::class)->find($id);
        if(!$director){
            throw $this->createNotFoundException('Aucun réalisateur trouvé !');
        }
        return $this->render('director/show.html.twig', [
            'director' => $director,
        ]);
    }


}



 

 

       




