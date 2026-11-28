<?php declare(strict_types=1);

namespace App\Dto;

use App\Enum\VideoDownloadFormat;
use Symfony\Component\Validator\Constraints as Assert;

class VideoDownloadRequestInputDto {
    public function __construct(
        #[Assert\NotBlank(message: 'The link is required')]
        #[Assert\Url(message: 'The link must be a valid URL')]
        public ?string $link = null,

        public ?VideoDownloadFormat $format = null,
    ) {}
}
