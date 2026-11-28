<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async_download')]
final class ExtractVideoMessage {
    public function __construct(
        public string $downloadId,
    ) {}
}
