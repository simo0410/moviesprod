<?php

namespace App\Controller;

use App\Entity\Artist;
use App\Form\ArtistType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/artist')]  //préfixe pour TOUTES les routes de la classe

final class ArtistController extends AbstractController
{
    //méthode index
    #[Route('/', name: 'app_artist_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $artists = $em->getRepository(Artist::class)->findAll();
        return $this->render('artist/index.html.twig', [
            'artists' => $artists,
            'title' => 'Liste des artistes',
        ]);
    }

    //Méthode Formulaire create
    #[Route('/new', name: 'app_artist_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $artist = new Artist();                                    // un objet vide
        $form = $this->createForm(ArtistType::class, $artist);     // le formulaire lié à cet objet
        $form->handleRequest($request);                            // lire les données

        if ($form->isSubmitted() && $form->isValid()) {             // envoyé et correct 
            $em->persist($artist);                                 // préparer
            $em->flush();                                          // Insert en base 

            $this->addFlash('success', 'Artiste ajouté !');

            return $this->redirectToRoute('app_artist_index');     // retour à la liste 
        }

        return $this->render('artist/new.html.twig', [             // sinon afficher le formulaire
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[Route('/{id}/edit', name: 'app_artist_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        //on cherche l'artiste existant(Artist c'est l'entité)
        $artist = $em->getRepository(Artist::class)->find($id);

        if (!$artist) {
            throw $this->createNotFoundException('Aucun artiste trouvé !');
        }

        //On crée le formulaire lié à cette catégorie (ArtistType c'est le formulaire => les champs)
        $form  = $this->createForm(ArtistType::class, $artist);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //pas de persist
            $em->flush();

            $this->addFlash('success', 'Artiste modifié !');
            return $this->redirectToRoute('app_artist_index');
        }

        return $this->render('artist/edit.html.twig', [
            'form' => $form,
            'artist' => $artist,
        ]);
    }

    //Méthode delete
    #[Route('/{id}/delete', name: 'app_artist_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $artist = $em->getRepository(Artist::class)->find($id);

        if(!$artist) {
            throw $this->createNotFoundException('Aucun artiste trouvé !');
        }

        //Le jeton envoyé par le formulaire est-il le bon ?
        if($this->isCsrfTokenValid('delete' . $artist->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($artist);
            $em->flush();

            $this->addFlash('success', 'Artiste supprimé !');
        }

        return $this->redirectToRoute('app_artist_index');

    }



    //Méthode show
    #[Route('/{id}', name: 'app_artist_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $artist = $em->getRepository(Artist::class)->find($id);
        if (!$artist) {
            throw $this->createNotFoundException('Aucun artiste trouvé');
        }

        return $this->render('artist/show.html.twig', [
            'artist' => $artist,
        ]);
    }
}
