<?php declare(strict_types=1);

namespace App\Entity;

use App\Enum\DownloadState;
use App\Enum\VideoDownloadFormat;
use App\Repository\VideoDownloadRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideoDownloadRepository::class)]
class VideoDownload implements DownloadEntity {
    #[ORM\Id]
    #[ORM\Column(length: 255)]
    private ?string $id = null;

    #[ORM\Column(length: 255)]
    private ?string $link = null;

    #[ORM\Column(nullable: true, enumType: VideoDownloadFormat::class)]
    private ?VideoDownloadFormat $format = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $error = null;

    #[ORM\Column(enumType: DownloadState::class)]
    private ?DownloadState $state = null;

    #[ORM\Column(type: 'datetime_milliseconds')]
    private ?\DateTimeImmutable $created_at = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(string $link): static
    {
        $this->link = $link;

        return $this;
    }

    public function getFormat(): ?VideoDownloadFormat
    {
        return $this->format;
    }

    public function setFormat(?VideoDownloadFormat $format): static
    {
        $this->format = $format;

        return $this;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): static
    {
        $this->fileName = $fileName;

        return $this;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): static
    {
        $this->error = $error;

        return $this;
    }

    public function getState(): ?DownloadState
    {
        return $this->state;
    }

    public function setState(DownloadState $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }
}
