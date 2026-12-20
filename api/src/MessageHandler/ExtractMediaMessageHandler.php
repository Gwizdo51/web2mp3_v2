<?php declare(strict_types=1);

namespace App\MessageHandler;

use App\Message\ExtractMediaMessage;
use App\Service\DownloadService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ExtractMediaMessageHandler {
    public function __construct(
        protected readonly DownloadService $downloadService,
    ) {}

    public function __invoke(ExtractMediaMessage $message): void {
        $this->downloadService->extractMedia($message->id, $message->type);
    }
}
