<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    /**
     * Matériels triés par nom, AVEC leur catégorie, en une seule requête SQL.
     *
     * - innerJoin + addSelect('c') : la catégorie est chargée dans la même requête.
     *   Sans addSelect, Doctrine ferait une requête de plus par catégorie affichée
     *   (le fameux problème « N+1 »).
     * - Si $recherche est fourni, on ne garde que les noms qui le contiennent.
     *   La valeur passe par un PARAMÈTRE (:recherche) et n'est jamais collée dans
     *   le SQL : la base la traite comme une simple donnée, d'où aucune injection possible.
     *
     * @return Materiel[]
     */
    public function findAvecCategorie(?string $recherche = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->innerJoin('m.categorie', 'c')
            ->addSelect('c')
            ->orderBy('m.nom', 'ASC');

        if ($recherche !== null && $recherche !== '') {
            $qb->andWhere('m.nom LIKE :recherche')
               ->setParameter('recherche', '%'.$recherche.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
