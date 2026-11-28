<?php

namespace App\MessageHandler;

use App\Message\ExtractVideoMessage;
use App\Service\DownloadService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ExtractVideoMessageHandler {
    public function __construct(
        protected readonly DownloadService $downloadService,
    ) {}

    public function __invoke(ExtractVideoMessage $message): void {
        $this->downloadService->extractVideo($message->downloadId);
    }
}
