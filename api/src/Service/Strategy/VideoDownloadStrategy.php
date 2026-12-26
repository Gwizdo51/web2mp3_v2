<?php declare(strict_types=1);

namespace App\Service\Strategy;

use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\AudioDownload;
use App\Entity\DownloadEntity;
use App\Entity\VideoDownload;
use App\Enum\DownloadState;
use App\Repository\VideoDownloadRepository;
use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

class VideoDownloadStrategy implements MediaDownloadStrategy {
    public function __construct(
        protected readonly VideoDownloadRepository $videoDownloadRepository,
    ) {}

    public function findSameDownload(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload|null {
        assert($downloadRequestInputDto instanceof VideoDownloadRequestInputDto);
        return $this->videoDownloadRepository->findSameDownload($downloadRequestInputDto);
    }

    public function createDownloadEntity(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload {
        assert($downloadRequestInputDto instanceof VideoDownloadRequestInputDto);
        $now = new DateTimeImmutable();
        $newDownload = new VideoDownload();
        $newDownload->setId(Uuid::v7()->toString());
        $newDownload->setLink($downloadRequestInputDto->link);
        $newDownload->setFormat($downloadRequestInputDto->format);
        $newDownload->setState(DownloadState::Waiting);
        $newDownload->setCreatedAt($now);
        return $newDownload;
    }

    public function getDownloadEntity(string $id): VideoDownload|null {
        return $this->videoDownloadRepository->find($id);
    }

    public function getSpecificCommandArguments(DownloadEntity $download): array {
        assert($download instanceof VideoDownload);
        $downloadFormat = $download->getFormat()?->value;
        return $downloadFormat !== null ? ['--remux-video', $downloadFormat] : [];
    }
}
