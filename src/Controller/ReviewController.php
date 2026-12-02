<?php

namespace App\Controller;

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
            'title' => 'Liste des films',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name:'app_review_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($review);
            $em->flush();

            $this->addFlash('success', 'Critique ajoutée !');

            return $this->redirectToRoute('app_film_show', ['id' => $review->getFilm()->getId()]);
        }

        return $this->render('review/new.html.twig', [
            'form' => $form,
        ]);
    }
}




 

   