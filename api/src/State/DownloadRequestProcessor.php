<?php declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\ApiResource\DownloadRequest;
use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Service\DownloadService;
use RuntimeException;

/**
 * @implements ProcessorInterface<AudioDownloadRequestInputDto|VideoDownloadRequestInputDto, DownloadRequest>
 */
class DownloadRequestProcessor implements ProcessorInterface {
    public function __construct(
        protected readonly DownloadService $downloadService,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed {
        // return $this->downloadService->processDownloadRequest($data);
        // dump(__METHOD__.' called', $data);
        if ($data instanceof AudioDownloadRequestInputDto) {
            // dump('$data is AudioDownloadRequestInputDto');
            $response = $this->downloadService->processAudioDownloadRequest($data);
        }
        else if ($data instanceof VideoDownloadRequestInputDto) {
            // dump('$data is VideoDownloadRequestInputDto');
            $response = $this->downloadService->processVideoDownloadRequest($data);
        }
        else {
            throw new RuntimeException('$data is of a wrong type');
        }
        return $response;
    }
}
