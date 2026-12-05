<?php

namespace App\Controller;

use App\Entity\Film;
use App\Entity\Review;
use App\Form\ReviewType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/review')]
final class ReviewController extends AbstractController
{
    #[Route('/', name: 'app_review', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $reviews = $em->getRepository(Review::class)->findAll();

        return $this->render('review/index.html.twig', [
            'reviews' => $reviews,
            'title' => 'Liste des critiques',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_review_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $review = new Review();
        $filmId = $request->query->getInt('film'); // lit ?film=6 -> 6 (ou 0 s'il n'y a rien)
        if($filmId > 0) {
            $film = $em->getRepository(Film::class)->find($filmId);
            if($film){
                $review->setFilm($film);   // le film est déjà dans l'objet
            }
        }

        $form = $this->createForm(ReviewType::class, $review);  // donc le formulaire l'affiche sélectionné
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($review);
            $em->flush();

            $this->addFlash('success', 'Critique ajoutée !');

            return $this->redirectToRoute('app_film_show', ['id' => $review->getFilm()->getId()]);
        }

        return $this->render('review/new.html.twig', [
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_review_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $review = $em->getRepository(Review::class)->find($id);

        if (!$review) {
            throw $this->createNotFoundException('Aucune critique trouvée !');
        }

        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Critique modifiée !');
            return $this->redirectToRoute('app_review');
        }

        return $this->render('review/edit.html.twig', [
            'form' => $form,
            'review' => $review,

        ]);
    }

    //Méthode delete
    #[Route('/{id}/delete', name: 'app_review_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $review = $em->getRepository(Review::class)->find($id);

        if (!$review) {
            throw $this->createNotFoundException('Aucune critique trouvée !');
        }

        if ($this->isCsrfTokenValid('delete' . $review->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($review);
            $em->flush();

            $this->addFlash('success', 'Critique supprimée !');
        }

        return $this->redirectToRoute('app_review');
    }

    #[Route('/{id}', name: 'app_review_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $review = $em->getRepository(Review::class)->find($id);
        if(!$review) {
            throw $this->createNotFoundException('Aucun critique trouvée !');
        }
        return $this->render('review/show.html.twig', [
            'review' => $review,
        ]);

    }
}


 
