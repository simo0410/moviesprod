<?php

namespace App\Controller;

use App\Entity\Film;
use App\Form\FilmType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/film')]

final class FilmController extends AbstractController
{
    #[Route('/', name: 'app_film', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $films = $em->getRepository(Film::class)->findAll();

        return $this->render('film/index.html.twig', [
            'films' => $films,
            'title' => 'Liste des films',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_film_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $film = new Film();
        $form = $this->createForm(FilmType::class, $film);   //créer le formulaire et le lier à l'objet vide
        $form->handleRequest($request);   //lire les données envoyés s'il y en a

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($film);
            $em->flush();

            $this->addFlash('success', 'Film ajouté !');

            return $this->redirectToRoute('app_film');
        }

        return $this->render('film/new.html.twig', [
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_film_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        //On cherche le film existant(Film c'est l'entité => les données)
        $film = $em->getRepository(Film::class)->find($id);

        if (!$film) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

        //On crée le formulaire lié à ce film (FilmType c'est le formulaire => les champs)
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //Pas de persist()
            $em->flush();

            $this->addFlash('success', 'Film modifié !');
            return $this->redirectToRoute('app_film');
        }

        return $this->render('film/edit.html.twig', [
            'form' => $form,
            'film' => $film,
        ]);
    }

    //méthode delete
    #[Route('/{id}delete', name: 'app_film_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $film = $em->getRepository(Film::class)->find($id);

        if (!$film) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

       // return $this->redirectToRoute('app_film_show', ['id' => $film->getId()]);

        //Le jeton envoyé par le formulaire est-il le bon ?
        if ($this->isCsrfTokenValid('delete' . $film->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($film);  //préparer la suppression
            $em->flush();            //Delete en base

            $this->addFlash('success', 'Film suupprimé !');
        }

        return $this->redirectToRoute('app_film');
    }
    

    //Méthode show
    #[Route('/{id}', name: 'app_film_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $film = $em->getRepository(Film::class)->find($id);

        if (!$film) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

        return $this->render('film/show.html.twig', [
            'film' => $film,

        ]);
    }
}
