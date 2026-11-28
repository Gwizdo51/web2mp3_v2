<?php declare(strict_types=1);

namespace App\Repository;

use App\Dto\AudioDownloadRequestInputDto;
use App\Entity\AudioDownload;
use App\Enum\DownloadState;
// use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AudioDownload>
 */
class AudioDownloadRepository extends ServiceEntityRepository {
    public function __construct(ManagerRegistry $registry) {
        parent::__construct($registry, AudioDownload::class);
    }

//    /**
//     * @return Download[] Returns an array of Download objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Download
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findSameDownload(AudioDownloadRequestInputDto $audioDownloadRequestInputDto): ?AudioDownload {
        $qb = $this->createQueryBuilder('d');
        return $qb
            ->andWhere('d.link = :link')
            ->setParameter('link', $audioDownloadRequestInputDto->link)
            ->andWhere('d.format = :format')
            ->setParameter('format', $audioDownloadRequestInputDto->format)
            ->andWhere('d.quality = :quality')
            ->setParameter('quality', $audioDownloadRequestInputDto->quality)
            ->andWhere($qb->expr()->in('d.state', [
                DownloadState::Waiting->value,
                DownloadState::Running->value,
                DownloadState::Succeeded->value,
            ]))
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    // public function getQueuePosition(DateTimeImmutable $createdAt): int {
    //     $qb = $this->createQueryBuilder('d');
    //     return $qb
    //         ->andWhere('d.createdAt < :created_at')
    //         ->setParameter('created_at', $createdAt)
    //         ->andWhere($qb->expr()->in('d.state', [
    //             DownloadState::Waiting->value,
    //             DownloadState::Running->value,
    //         ]))
    //         ->select('COUNT(d.id)')
    //         ->getQuery()
    //         ->getSingleScalarResult()
    //     ;
    // }

    // public function getWaitingDownloadsQueuePositions(): array {
    //     $qb = $this->createQueryBuilder('d2');
    //     $subquery = $qb
    //         ->andWhere('d2.createdAt < d1.createdAt')
    //         ->andWhere($qb->expr()->in('d2.state', [
    //             DownloadState::Waiting->value,
    //             DownloadState::Running->value,
    //         ]))
    //         ->select('COUNT(d2.id)')
    //         ->getDQL()
    //     ;
    //     $waitingState = DownloadState::Waiting->value;
    //     return $this->createQueryBuilder('d1')
    //         ->select('d1 download')
    //         ->addSelect("({$subquery}) queuePosition")
    //         ->andWhere("d1.state = '{$waitingState}'")
    //         ->getQuery()
    //         ->getArrayResult()
    //     ;
    // }
}
