<?php declare(strict_types=1);

namespace App\Service;

use App\ApiResource\DownloadRequest;
use App\Dto\AudioDownloadRequestInputDto;
use App\Dto\VideoDownloadRequestInputDto;
use App\Entity\AudioDownload;
use App\Entity\DownloadView;
use App\Entity\VideoDownload;
use App\Enum\AudioDownloadQuality;
use App\Enum\DownloadState;
use App\Enum\DownloadType;
use App\Message\BroadcastQueueUpdateMessage;
use App\Message\DeleteFileMessage;
use App\Message\ExtractAudioMessage;
use App\Message\ExtractVideoMessage;
use App\Repository\AudioDownloadRepository;
use App\Repository\DownloadViewRepository;
use App\Repository\VideoDownloadRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\DelayStamp;
use Symfony\Component\Process\Process;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Uid\Uuid;

class DownloadService {
    protected readonly array $downloadQualityToInt;

    public function __construct(
        protected readonly EntityManagerInterface $em,
        protected readonly MessageBusInterface $bus,
        protected readonly AudioDownloadRepository $audioDownloadRepository,
        protected readonly VideoDownloadRepository $videoDownloadRepository,
        protected readonly DownloadViewRepository $downloadViewRepository,
        protected readonly HubInterface $hub,
        #[Autowire(env: 'DEFAULT_URI')]
        protected readonly string $defaultUri,
        protected readonly SerializerInterface $serializer,
        protected readonly Filesystem $filesystem,
        protected readonly LoggerInterface $logger,
    ) {
        $this->downloadQualityToInt = [
            AudioDownloadQuality::Best->value => 0,
            AudioDownloadQuality::Good->value => 2,
            AudioDownloadQuality::Average->value => 4,
            AudioDownloadQuality::Poor->value => 6,
        ];
    }

    public function processAudioDownloadRequest(AudioDownloadRequestInputDto $audioDownloadRequestInputDto): DownloadRequest {
        $this->logger->info(__METHOD__.' - New audio download request received', ['$audioDownloadRequestInputDto' => $audioDownloadRequestInputDto]);
        // check if another download has the same parameters
        $sameDownload = $this->audioDownloadRepository->findSameDownload($audioDownloadRequestInputDto);
        dump('$sameDownload', $sameDownload);
        if ($sameDownload !== null) {
            // return the download found to the user
            /** @var DownloadView $sameDownloadView */
            $sameDownloadView = $this->downloadViewRepository->find($sameDownload->getId());
            dump('$sameDownloadView', $sameDownloadView);
            $downloadRequest = new DownloadRequest(
                id: $sameDownloadView->getId(),
                state: $sameDownloadView->getState(),
                fileName: $sameDownloadView->getFileName(),
                error: $sameDownloadView->getError(),
                queuePosition: $sameDownloadView->getQueuePosition(),
            );
            $this->logger->info(__METHOD__.' - Same download found', ['$downloadRequest' => $downloadRequest]);
        }
        else {
            $now = new DateTimeImmutable();
            // create and save a new instance of AudioDownload in the database
            $newDownload = new AudioDownload();
            $newDownload->setId(Uuid::v7()->toString());
            $newDownload->setLink($audioDownloadRequestInputDto->link);
            $newDownload->setFormat($audioDownloadRequestInputDto->format);
            $newDownload->setQuality($audioDownloadRequestInputDto->quality);
            $newDownload->setState(DownloadState::Waiting);
            $newDownload->setCreatedAt($now);
            $this->em->persist($newDownload);
            $this->em->flush();
            // return the new download to the user
            /** @var DownloadView $newDownloadView */
            $newDownloadView = $this->downloadViewRepository->find($newDownload->getId());
            $downloadRequest = new DownloadRequest(
                id: $newDownload->getId(),
                state: $newDownload->getState(),
                fileName: $newDownload->getFileName(),
                error: $newDownload->getError(),
                queuePosition: $newDownloadView->getQueuePosition(),
            );
            // // dispatch the message to download the link
            $this->logger->info(__METHOD__.' - Same download not found, dispatching message', ['$downloadRequest' => $downloadRequest]);
            $this->bus->dispatch(new ExtractAudioMessage($newDownload->getId()));
        }
        return $downloadRequest;
    }

    public function processVideoDownloadRequest(VideoDownloadRequestInputDto $videoDownloadRequestInputDto): DownloadRequest {
        $this->logger->info(__METHOD__.' - New video download request received', ['$videoDownloadRequestInputDto' => $videoDownloadRequestInputDto]);
        // check if another download has the same parameters
        $sameDownload = $this->videoDownloadRepository->findSameDownload($videoDownloadRequestInputDto);
        dump('$sameDownload', $sameDownload);
        if ($sameDownload !== null) {
            // return the download found to the user
            /** @var DownloadView $sameDownloadView */
            $sameDownloadView = $this->downloadViewRepository->find($sameDownload->getId());
            dump('$sameDownloadView', $sameDownloadView);
            $downloadRequest = new DownloadRequest(
                id: $sameDownloadView->getId(),
                state: $sameDownloadView->getState(),
                fileName: $sameDownloadView->getFileName(),
                error: $sameDownloadView->getError(),
                queuePosition: $sameDownloadView->getQueuePosition(),
            );
            $this->logger->info(__METHOD__.' - Same download found', ['$downloadRequest' => $downloadRequest]);
        }
        else {
            $now = new DateTimeImmutable();
            // create and save a new instance of AudioDownload in the database
            $newDownload = new VideoDownload();
            $newDownload->setId(Uuid::v7()->toString());
            $newDownload->setLink($videoDownloadRequestInputDto->link);
            $newDownload->setFormat($videoDownloadRequestInputDto->format);
            $newDownload->setState(DownloadState::Waiting);
            $newDownload->setCreatedAt($now);
            $this->em->persist($newDownload);
            $this->em->flush();
            // return the new download to the user
            /** @var DownloadView $newDownloadView */
            $newDownloadView = $this->downloadViewRepository->find($newDownload->getId());
            $downloadRequest = new DownloadRequest(
                id: $newDownload->getId(),
                state: $newDownload->getState(),
                fileName: $newDownload->getFileName(),
                error: $newDownload->getError(),
                queuePosition: $newDownloadView->getQueuePosition(),
            );
            // // dispatch the message to download the link
            $this->logger->info(__METHOD__.' - Same download not found, dispatching message', ['$downloadRequest' => $downloadRequest]);
            $this->bus->dispatch(new ExtractVideoMessage($newDownload->getId()));
        }
        return $downloadRequest;
    }

    public function extractAudio(string $downloadId): void {
        $this->logger->info(__METHOD__.' - Called', ['$downloadId' => $downloadId]);
        // retrieve the download from the database
        /** @var AudioDownload */
        $download = $this->audioDownloadRepository->find($downloadId);
        // set the state to "running"
        $download->setState(DownloadState::Running);
        $this->em->flush();
        // create a DownloadRequest object to broadcast the state
        $downloadRequest = new DownloadRequest(
            id: $downloadId,
            state: DownloadState::Running,
            queuePosition: 0,
        );
        // broadcast the queue update to all waiting downloads
        $this->bus->dispatch(new BroadcastQueueUpdateMessage());
        // notify the start of the process with Mercure
        $this->broadcastUpdate($downloadRequest);
        // download the file with yt-dlp
        $this->filesystem->mkdir("/app/public/storage/{$downloadId}");
        $downloadProcessCommand = ['yt-dlp', '-x', '--audio-format', $download->getFormat()->value, '--audio-quality', $this->downloadQualityToInt[$download->getQuality()->value],
            '-o', "/app/public/storage/{$downloadId}/%(title)s.%(ext)s", '--no-playlist', '--no-cache-dir', '--extractor-args', 'generic:impersonate', $download->getLink()];
        $this->logger->info(__METHOD__.' - Starting new download process - Command: "'.implode(' ', $downloadProcessCommand).'"');
        $downloadProcess = new Process($downloadProcessCommand);
        $downloadProcess->setTimeout(300);
        $downloadProcess->run();
        if ($downloadProcess->isSuccessful()) {
            $this->logger->info(__METHOD__.' - Download process successful');
            $this->logger->info(__METHOD__." - Output:\n".trim($downloadProcess->getOutput()));
            $this->logger->info(__METHOD__." - Error output:\n".trim($downloadProcess->getErrorOutput()));
            $downloadRequest->state = DownloadState::Succeeded;
            $download->setState(DownloadState::Succeeded);
            // retrieve the name of the generated file
            $lsProcess = new Process(['ls', "/app/public/storage/{$downloadId}"]);
            $lsProcess->mustRun();
            $filename = trim($lsProcess->getOutput());
            $downloadRequest->fileName = $filename;
            $download->setFileName($filename);
            // queue the file deletion job
            $this->logger->info(__METHOD__.' - Dispatching file deletion message');
            $this->bus->dispatch(new DeleteFileMessage($downloadId, DownloadType::Audio), [
                new DelayStamp(60 * 1000),
                // new DelayStamp(30 * 60 * 1000),
            ]);
        }
        else {
            $this->logger->error(__METHOD__.' - Download process failed');
            $this->logger->info(__METHOD__." - Output:\n".trim($downloadProcess->getOutput()));
            $errorOutput = trim($downloadProcess->getErrorOutput());
            $this->logger->info(__METHOD__." - Error output:\n{$errorOutput}");
            // delete the folder that was created for the download
            $this->filesystem->remove("/app/public/storage/{$downloadId}");
            // update the download state
            $downloadRequest->state = DownloadState::Failed;
            $downloadRequest->error = $errorOutput;
            $download->setState(DownloadState::Failed);
            $download->setError($errorOutput);
        }
        // sleep(10);
        // $this->filesystem->dumpFile("/app/public/storage/{$downloadRequest->id}/test.txt", "test\n");
        // $downloadRequest->state = DownloadState::Succeeded;
        // $download->setState(DownloadState::Succeeded);
        // $downloadRequest->fileName = 'test.txt';
        // $download->setFileName('test.txt');
        $this->em->flush();
        $this->broadcastUpdate($downloadRequest);
    }

    // yt-dlp -o "./%(title)s.%(ext)s" --no-playlist --no-cache-dir --extractor-args generic:impersonate https://www.youtube.com/watch?v=q6EoRBvdVPQ
    // yt-dlp -o "./%(title)s.%(ext)s" --no-playlist --no-cache-dir --extractor-args generic:impersonate --remux-video mp4 https://www.youtube.com/watch?v=q6EoRBvdVPQ

    public function extractVideo(string $downloadId) {
        $this->logger->info(__METHOD__.' - Called', ['$downloadId' => $downloadId]);
        // retrieve the download from the database
        /** @var VideoDownload */
        $download = $this->videoDownloadRepository->find($downloadId);
        // set the state to "running"
        $download->setState(DownloadState::Running);
        $this->em->flush();
        // create a DownloadRequest object to broadcast the state
        $downloadRequest = new DownloadRequest(
            id: $downloadId,
            state: DownloadState::Running,
            queuePosition: 0,
        );
        // broadcast the queue update to all waiting downloads
        // $this->bus->dispatch(new BroadcastQueueUpdateMessage());
        // notify the start of the process with Mercure
        // $this->broadcastUpdate($downloadRequest);
        // download the file with yt-dlp
        $this->filesystem->mkdir("/app/public/storage/{$downloadId}");
        $downloadProcessCommand = ['yt-dlp', '-o', "/app/public/storage/{$downloadId}/%(title)s.%(ext)s", '--no-playlist', '--no-cache-dir', '--extractor-args', 'generic:impersonate'];
        $downloadFormat = $download->getFormat()?->value;
        if ($downloadFormat !== null) {
            $downloadProcessCommand = [...$downloadProcessCommand, '--remux-video', $downloadFormat];
        }
        $downloadProcessCommand = [...$downloadProcessCommand, $download->getLink()];
        $this->logger->info(__METHOD__.' - Starting new download process - Command: "'.implode(' ', $downloadProcessCommand).'"');
        $downloadProcess = new Process($downloadProcessCommand);
        $downloadProcess->setTimeout(300);
        $downloadProcess->run();
        if ($downloadProcess->isSuccessful()) {
            $this->logger->info(__METHOD__.' - Download process successful');
            $this->logger->info(__METHOD__." - Output:\n".trim($downloadProcess->getOutput()));
            $this->logger->info(__METHOD__." - Error output:\n".trim($downloadProcess->getErrorOutput()));
            $downloadRequest->state = DownloadState::Succeeded;
            $download->setState(DownloadState::Succeeded);
            // retrieve the name of the generated file
            $lsProcess = new Process(['ls', "/app/public/storage/{$downloadId}"]);
            $lsProcess->mustRun();
            $filename = trim($lsProcess->getOutput());
            $downloadRequest->fileName = $filename;
            $download->setFileName($filename);
            // queue the file deletion job
            $this->logger->info(__METHOD__.' - Dispatching file deletion message');
            $this->bus->dispatch(new DeleteFileMessage($downloadId, DownloadType::Video), [
                new DelayStamp(60 * 1000),
                // new DelayStamp(30 * 60 * 1000),
            ]);
        }
        else {
            $this->logger->error(__METHOD__.' - Download process failed');
            $this->logger->info(__METHOD__." - Output:\n".trim($downloadProcess->getOutput()));
            $errorOutput = trim($downloadProcess->getErrorOutput());
            $this->logger->info(__METHOD__." - Error output:\n{$errorOutput}");
            // delete the folder that was created for the download
            $this->filesystem->remove("/app/public/storage/{$downloadId}");
            // update the download state
            $downloadRequest->state = DownloadState::Failed;
            $downloadRequest->error = $errorOutput;
            $download->setState(DownloadState::Failed);
            $download->setError($errorOutput);
        }
        // sleep(10);
        // $this->filesystem->dumpFile("/app/public/storage/{$downloadRequest->id}/test.txt", "test\n");
        // $downloadRequest->state = DownloadState::Succeeded;
        // $download->setState(DownloadState::Succeeded);
        // $downloadRequest->fileName = 'test.txt';
        // $download->setFileName('test.txt');
        $this->em->flush();
        $this->broadcastUpdate($downloadRequest);
    }

    public function deleteFile(string $id, DownloadType $type): void {
        $this->logger->info(__METHOD__." - Deleting folder \"{$id}\"");
        $this->filesystem->remove("/app/public/storage/{$id}");
        // update the state of the download in the database
        $repository = match ($type) {
            DownloadType::Audio => $this->audioDownloadRepository,
            DownloadType::Video => $this->videoDownloadRepository,
        };
        /** @var AudioDownload|VideoDownload */
        $download = $repository->find($id);
        $download->setState(DownloadState::Deleted);
        $this->em->flush();
    }

    protected function broadcastUpdate(DownloadRequest $downloadRequest) {
        $this->logger->info(__METHOD__.' - Broadcasting update', ['$downloadRequest' => $downloadRequest]);
        $jsonContent = $this->serializer->serialize($downloadRequest, 'json');
        $this->hub->publish(new Update(
            topics: "{$this->defaultUri}/downloads/{$downloadRequest->id}",
            data: $jsonContent,
        ));
    }

    public function broadcastQueueUpdate(): void {
        // retrieve all the downloads in waiting state, along with their queue positions
        /** @var array<DownloadView> */
        $waitingDownloads = $this->downloadViewRepository->findBy(['state' => DownloadState::Waiting]);
        $this->logger->info(__METHOD__.' - Broadcasting queue position updates', ['$waitingDownloads' => $waitingDownloads]);
        foreach ($waitingDownloads as $waitingDownload) {
            // create a DownloadRequest object and broadcast it via Mercure
            $this->broadcastUpdate(new DownloadRequest(
                id: $waitingDownload->getId(),
                state: $waitingDownload->getState(),
                queuePosition: $waitingDownload->getQueuePosition(),
            ));
        }
    }

    public function updateYtdlpBinary(): void {
        $this->logger->info(__METHOD__.' - Updating yt-dlp');
        $updateProcess = new Process(['yt-dlp', '-U']);
        $updateProcess->setTimeout(300);
        $updateProcess->run();
        if ($updateProcess->isSuccessful()) {
            $this->logger->info(__METHOD__.' - Successfully updated yt-dlp');
        }
        else {
            $this->logger->error(__METHOD__.' - Error while updating yt-dlp');
        }
        $this->logger->info(__METHOD__." - Output:\n".trim($updateProcess->getOutput()));
        $this->logger->info(__METHOD__." - Error output:\n".trim($updateProcess->getErrorOutput()));
    }
}
