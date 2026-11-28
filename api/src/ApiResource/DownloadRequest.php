<?php declare(strict_types=1);

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Enum\DownloadState;
use App\State\DownloadRequestProcessor;
use Symfony\Component\Serializer\Attribute\Groups;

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
    // normalizationContext: ['groups' => ['download_request:get']],
)]
class DownloadRequest {
    public function __construct(
        // #[Groups([
        //     'download_request:get',
        // ])]
        public ?string $id = null,

        // #[Groups([
        //     'download_request:get',
        // ])]
        public ?DownloadState $state = null,

        // #[Groups([
        //     'download_request:get',
        // ])]
        public ?string $fileName = null,

        // #[Groups([
        //     'download_request:get',
        // ])]
        public ?string $error = null,

        // #[Groups([
        //     'download_request:get',
        // ])]
        public ?int $queuePosition = null,
    ) {}
}
