<?php declare(strict_types=1);

namespace App\Repository;

use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\VideoDownload;
use App\Enum\DownloadState;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VideoDownload>
 */
class VideoDownloadRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VideoDownload::class);
    }

//    /**
//     * @return VideoDownload[] Returns an array of VideoDownload objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?VideoDownload
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findSameDownload(VideoDownloadRequestInputDto $videoDownloadRequestInputDto): ?VideoDownload {
        $qb = $this->createQueryBuilder('d');
        $tmpQuery = $qb
            ->andWhere('d.link = :link')
            ->setParameter('link', $videoDownloadRequestInputDto->link)
            ->andWhere($qb->expr()->in('d.state', [
                DownloadState::Waiting->value,
                DownloadState::Running->value,
                DownloadState::Succeeded->value,
            ]))
        ;
        if ($videoDownloadRequestInputDto->format === null) {
            $finalQuery = $tmpQuery
                ->andWhere('d.format IS NULL')
            ;
        }
        else {
            $finalQuery = $tmpQuery
                ->andWhere('d.format = :format')
                ->setParameter('format', $videoDownloadRequestInputDto->format)
            ;
        }
        return $finalQuery
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}
