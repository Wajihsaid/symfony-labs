<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }
    public function searchByName(string $keyword): array
    {
        $entityManager = $this->getEntityManager();

        // ✅ DQL query
        $dql = 'SELECT e FROM App\Entity\Event e WHERE e.name LIKE :$keyword ORDER BY e.name DESC';

        $query = $entityManager->createQuery($dql)
            ->setParameter('$keyword', '%' . $keyword . '%');

        return $query->getResult();
    }
    public function searchByCategory(?string $nameCategory): array
    {
        $entityManager = $this->getEntityManager();

        $dql = 'SELECT e 
                FROM App\Entity\Event e 
                JOIN e.category c 
                WHERE c.name LIKE :nameCategory';

        $query = $entityManager->createQuery($dql)
            ->setParameter('nameCategory', '%' . $nameCategory . '%');

        return $query->getResult();
    }
    //    /**
    //     * @return Event[] Returns an array of Event objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Event
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
