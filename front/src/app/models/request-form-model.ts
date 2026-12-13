import { AudioDownloadFormat, AudioDownloadQuality, DownloadType, VideoDownloadFormat } from "../types";

export class RequestFormModel {
    public link: string = '';
    public type: DownloadType = 'audio';
    public audioFormat: AudioDownloadFormat = 'mp3';
    public audioQuality: AudioDownloadQuality = 'best';
    public videoFormat: VideoDownloadFormat = 'mp4';

    public constructor(obj?: Partial<RequestFormModel>) {
        if (obj) {
            Object.assign(this, obj);
        }
    }
}
