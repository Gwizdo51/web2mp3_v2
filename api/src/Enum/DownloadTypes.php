<?php declare(strict_types=1);

namespace App\Enum;

enum DownloadTypes: string {
    case Audio = 'audio';
    case Video = 'video';
}
