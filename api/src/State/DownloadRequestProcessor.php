<?php declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\ApiResource\DownloadRequest;
use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Service\DownloadService;

/**
 * @implements ProcessorInterface<AudioDownloadRequestInputDto|VideoDownloadRequestInputDto, DownloadRequest>
 */
class DownloadRequestProcessor implements ProcessorInterface {
    public function __construct(
        protected readonly DownloadService $downloadService,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed {
        return $this->downloadService->processDownloadRequest($data);
    }
}
