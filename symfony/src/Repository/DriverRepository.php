<?php

namespace App\Repository;

use App\Entity\Driver;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Driver>
 */
class DriverRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Driver::class);
    }

    /**
     * Пошук водіїв з опційними фільтрами (status, licenseCategory, fullName).
     *
     * @param array<string, string> $params
     * @return Driver[]
     */
    public function search(array $params = []): array
    {
        $qb = $this->createQueryBuilder('driver');

        if (!empty($params['status'])) {
            $qb->andWhere('driver.status = :status')
                ->setParameter('status', $params['status']);
        }

        if (!empty($params['licenseCategory'])) {
            $qb->andWhere('driver.licenseCategory = :category')
                ->setParameter('category', $params['licenseCategory']);
        }

        if (!empty($params['fullName'])) {
            $qb->andWhere('driver.fullName LIKE :name')
                ->setParameter('name', '%' . $params['fullName'] . '%');
        }

        return $qb->orderBy('driver.id', 'ASC')->getQuery()->getResult();
    }
}
