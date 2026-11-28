<?php declare(strict_types=1);

namespace App\Enum;

enum AudioDownloadQuality: string {
    case Best = 'best';
    case Good = 'good';
    case Average = 'average';
    case Poor = 'poor';
}
