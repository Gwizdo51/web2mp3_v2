<?php declare(strict_types=1);

namespace App\Message;

use App\Enum\DownloadType;
use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async_download')]
final class ExtractMediaMessage {
    public function __construct(
        public string $id,
        public DownloadType $type,
    ) {}
}
