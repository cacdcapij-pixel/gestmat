<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // --- Catégories ---
        $categories = [];
        foreach (['Ordinateurs portables', 'Vidéoprojecteurs', 'Caméras', 'Kits Arduino'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[$nom] = $categorie;
        }

        // --- Matériels ---
        // [nom, catégorie, description (ou null), date d'achat (ou null)]
        // Certains n'ont ni description ni date d'achat, comme le demande le sujet.
        $materiels = [
            ['Ordinateur portable Dell Latitude 5440', 'Ordinateurs portables', 'Core i5, 16 Go de RAM, SSD 512 Go. Chargeur fourni.', '2024-09-02'],
            ['Ordinateur portable HP ProBook 450', 'Ordinateurs portables', 'Écran 15,6 pouces, pavé numérique.', '2023-01-16'],
            ['Ordinateur portable Lenovo ThinkPad E14', 'Ordinateurs portables', null, null],
            ['MacBook Air M2', 'Ordinateurs portables', 'Réservé en priorité à la section vidéo.', '2025-03-10'],
            ['Vidéoprojecteur Epson EB-W51', 'Vidéoprojecteurs', 'Câbles HDMI et VGA dans la housse.', '2022-11-21'],
            ['Vidéoprojecteur BenQ MW560', 'Vidéoprojecteurs', null, '2021-06-14'],
            ['Vidéoprojecteur portable Optoma ML750e', 'Vidéoprojecteurs', null, null],
            ['Caméra Sony HDR-CX405', 'Caméras', 'Carte SD 64 Go et batterie de rechange.', '2023-10-05'],
            ['Caméra GoPro Hero 12', 'Caméras', 'Avec caisson étanche et fixation casque.', null],
            ['Webcam Logitech C920', 'Caméras', null, '2024-02-28'],
            ['Kit Arduino Uno Starter', 'Kits Arduino', 'Carte Uno R3, breadboard, LED, résistances, capteurs.', '2024-09-20'],
            ['Kit Arduino Mega Robotique', 'Kits Arduino', null, null],
        ];

        foreach ($materiels as $i => [$nom, $nomCategorie, $description, $date]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            // sprintf('%04d', 1) donne "0001" : on obtient MAT-0001, MAT-0002…
            $materiel->setReference(sprintf('MAT-%04d', $i + 1));
            $materiel->setDescription($description);
            $materiel->setDateAchat($date ? new \DateTimeImmutable($date) : null);
            $materiel->setCategorie($categories[$nomCategorie]);
            $manager->persist($materiel);
        }

        $manager->flush();
    }
}
