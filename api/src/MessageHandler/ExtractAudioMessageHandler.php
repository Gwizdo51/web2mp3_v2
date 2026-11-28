<?php declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\ExtractAudioMessage;
use App\Service\DownloadService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ExtractAudioMessageHandler {
    public function __construct(
        protected readonly DownloadService $downloadService,
    ) {}

    public function __invoke(ExtractAudioMessage $message): void {
        $this->downloadService->extractAudio($message->downloadId);
    }
}
