<?php declare(strict_types=1);

namespace App\Entity;

use App\Enum\DownloadState;

interface DownloadEntity {
    public function getId(): ?string;
    public function getLink(): ?string;
    public function getFileName(): ?string;
    public function setFileName(?string $fileName): static;
    public function getError(): ?string;
    public function setError(?string $error): static;
    public function getState(): ?DownloadState;
    public function setState(DownloadState $state): static;
}
