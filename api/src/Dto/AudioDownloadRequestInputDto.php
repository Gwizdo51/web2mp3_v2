<?php declare(strict_types=1);

namespace App\Dto;

use App\Enum\AudioDownloadFormat;
use App\Enum\AudioDownloadQuality;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Type;

class AudioDownloadRequestInputDto {
    public function __construct(
        #[Assert\NotBlank(message: 'The link is required')]
        #[Assert\Url(message: 'The link must be a valid URL')]
        public ?string $link = null,

        #[Assert\NotNull()]
        public ?AudioDownloadFormat $format = null,

        #[Assert\NotNull()]
        public ?AudioDownloadQuality $quality = null,
    ) {}
}
