<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Préfixe commun : toutes les routes de ce contrôleur commencent par /materiels
#[Route('/materiels')]
class MaterielController extends AbstractController
{
    #[Route('', name: 'app_materiel_index', methods: ['GET'])]
    public function index(Request $request, MaterielRepository $materielRepository): Response
    {
        // ?q=ordi → "ordi" ; absent → chaîne vide
        $recherche = trim($request->query->getString('q'));

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materielRepository->findAvecCategorie($recherche),
            'recherche' => $recherche,
        ]);
    }

    // \d+ : {id} doit être un nombre. Symfony charge le Materiel correspondant
    // à partir de l'id, et renvoie automatiquement une 404 s'il n'existe pas.
    #[Route('/{id}', name: 'app_materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_materiel_categorie', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function categorie(Categorie $categorie): Response
    {
        return $this->render('materiel/categorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }
}
