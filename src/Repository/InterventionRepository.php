<?php

namespace App\Repository;

use App\Entity\Intervention;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Intervention>
 */
class InterventionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Intervention::class);
    }

//    /**
//     * @return Intervention[] Returns an array of Intervention objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Intervention
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

        /**
     * Interventions non closes (avec leur machine), filtrées par la description si $mot n'est pas vide.
     *
     * @return Intervention[]
     */
    public function chercherOuvertes(string $mot = ''): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.machine', 'm')->addSelect('m')
            ->andWhere('i.statut != :clos')
            ->setParameter('clos', 'clos')
            ->orderBy('i.id', 'ASC');

        if ($mot !== '') {
            $qb->andWhere('LOWER(i.description) LIKE :mot')
                ->setParameter('mot', '%' . mb_strtolower($mot) . '%');
        }

        return $qb->getQuery()->getResult();
    }
        public function compterOuvertes(): int
    {
        return (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->andWhere('i.statut != :clos')
            ->setParameter('clos', 'clos')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
