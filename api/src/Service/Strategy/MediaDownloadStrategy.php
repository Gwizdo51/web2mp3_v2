<?php declare(strict_types=1);

namespace App\Service\Strategy;

use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\AudioDownload;
use App\Entity\VideoDownload;

interface MediaDownloadStrategy {
    /**
     * Returns the download request that has the same parameters, and is either
     * in the Waiting, Running or Succeded state. Returns null if it can't be found.
     * @template T of AudioDownloadRequestInputDto|VideoDownloadRequestInputDto
     * @param T $downloadRequestInputDto
     * @return (T is AudioDownloadRequestInputDto ? AudioDownload : VideoDownload)|null
     */
    public function findSameDownload(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload|null;

    /**
     * Creates a new download entity to be saved to the database.
     * @template T of AudioDownloadRequestInputDto|VideoDownloadRequestInputDto
     * @param T $downloadRequestInputDto
     * @return (T is AudioDownloadRequestInputDto ? AudioDownload : VideoDownload)
     */
    public function createDownloadEntity(AudioDownloadRequestInputDto|VideoDownloadRequestInputDto $downloadRequestInputDto): AudioDownload|VideoDownload;

    /**
     * Returns the download entity that has the requested ID.
     * @param string $id
     * @return AudioDownload|VideoDownload|null
     */
    public function getDownloadEntity(string $id): AudioDownload|VideoDownload|null;

    /**
     * Returns the array containing the command line arguments that are specific to this strategy.
     * @param AudioDownload|VideoDownload $download
     * @return array<string>
     */
    public function getSpecificCommandArguments(AudioDownload|VideoDownload $download): array;
}
