<?php

namespace App\Repository;

use App\Entity\PatouneUser;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PatouneUser>
 */
class PatouneUserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PatouneUser::class);
    }

    /**
     * Récupère le nombre total d'utilisateurs PatouneUser dans la base de données.
     *
     * Cette méthode utilise Doctrine QueryBuilder pour exécuter une requête SQL COUNT
     * sur la table des utilisateurs, en comptant le nombre total d'identifiants.
     *
     * @return int Le nombre total d'utilisateurs enregistrés.
     */
    public function getUserCount(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    //    /**
    //     * @return PatouneUser[] Returns an array of PatouneUser objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PatouneUser
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
