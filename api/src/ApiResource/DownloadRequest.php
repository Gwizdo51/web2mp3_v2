<?php declare(strict_types=1);

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Enum\DownloadState;
use App\State\DownloadRequestProcessor;

#[ApiResource(
    description: 'Used to make download requests',
    operations: [
        new Post(
            openapi: new Operation(
                summary: 'Make a new audio download request',
                description: 'Make a new audio download request',
            ),
            uriTemplate: 'download_request/audio',
            input: AudioDownloadRequestInputDto::class,
            processor: DownloadRequestProcessor::class,
        ),
        new Post(
            openapi: new Operation(
                summary: 'Make a new video download request',
                description: 'Make a video new download request',
            ),
            uriTemplate: 'download_request/video',
            input: VideoDownloadRequestInputDto::class,
            processor: DownloadRequestProcessor::class,
        ),
    ],
)]
class DownloadRequest {
    public function __construct(
        public ?string $id = null,
        public ?DownloadState $state = null,
        public ?string $fileName = null,
        public ?string $error = null,
        public ?int $queuePosition = null,
    ) {}
}
