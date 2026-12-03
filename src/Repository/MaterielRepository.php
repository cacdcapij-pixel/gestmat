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
