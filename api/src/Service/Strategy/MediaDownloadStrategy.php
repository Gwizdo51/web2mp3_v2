<?php declare(strict_types=1);

namespace App\Service\Strategy;

use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\DownloadEntity;

interface MediaDownloadStrategy {
    /**
     * Returns the download request that has the same parameters, and is either
     * in the 'Waiting', 'Running' or 'Succeded' state. Returns null if it can't be found.
     * @template T of AudioDownloadRequestInputDto|VideoDownloadRequestInputDto
     * @param T $downloadRequestInputDto
     * @return DownloadEntity|null
     */
    public function findSameDownload(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): DownloadEntity|null;

    /**
     * Creates a new download entity to be saved to the database.
     * @template T of AudioDownloadRequestInputDto|VideoDownloadRequestInputDto
     * @param T $downloadRequestInputDto
     * @return DownloadEntity
     */
    public function createDownloadEntity(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): DownloadEntity;

    /**
     * Returns the download entity that has the requested ID.
     * @param string $id
     * @return DownloadEntity|null
     */
    public function getDownloadEntity(string $id): DownloadEntity|null;

    /**
     * Returns the array containing the command line arguments that are specific to this strategy.
     * @param DownloadEntity $download
     * @return array<string>
     */
    public function getSpecificCommandArguments(DownloadEntity $download): array;
}
