<?php declare(strict_types=1);

namespace App\Enum;

enum DownloadType: string {
    case Audio = 'audio';
    case Video = 'video';
}
