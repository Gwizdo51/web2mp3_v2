<?php declare(strict_types=1);

namespace App\Service\Strategy;

use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\AudioDownload;
use App\Entity\DownloadEntity;
use App\Entity\VideoDownload;
use App\Enum\AudioDownloadQuality;
use App\Enum\DownloadState;
use App\Repository\AudioDownloadRepository;
use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

class AudioDownloadStrategy implements MediaDownloadStrategy {
    /** @var array<string, int> $downloadQualityToInt */
    protected readonly array $downloadQualityToInt;

    public function __construct(
        protected readonly AudioDownloadRepository $audioDownloadRepository,
    ) {
        $this->downloadQualityToInt = [
            AudioDownloadQuality::Best->value => 0,
            AudioDownloadQuality::Good->value => 2,
            AudioDownloadQuality::Average->value => 4,
            AudioDownloadQuality::Poor->value => 6,
        ];
    }

    public function findSameDownload(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload|null {
        assert($downloadRequestInputDto instanceof AudioDownloadRequestInputDto);
        return $this->audioDownloadRepository->findSameDownload($downloadRequestInputDto);
    }

    public function createDownloadEntity(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload {
        assert($downloadRequestInputDto instanceof AudioDownloadRequestInputDto);
        $now = new DateTimeImmutable();
        $newDownload = new AudioDownload();
        $newDownload->setId(Uuid::v7()->toString());
        $newDownload->setLink($downloadRequestInputDto->link);
        $newDownload->setFormat($downloadRequestInputDto->format);
        $newDownload->setQuality($downloadRequestInputDto->quality);
        $newDownload->setState(DownloadState::Waiting);
        $newDownload->setCreatedAt($now);
        return $newDownload;
    }

    public function getDownloadEntity(string $id): AudioDownload|null {
        return $this->audioDownloadRepository->find($id);
    }

    public function getSpecificCommandArguments(DownloadEntity $download): array {
        assert($download instanceof AudioDownload);
        return [
            '-x',
            '--audio-format',
            $download->getFormat()->value,
            '--audio-quality',
            (string) $this->downloadQualityToInt[$download->getQuality()->value],
        ];
    }
}
