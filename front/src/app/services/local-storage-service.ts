import { Injectable } from '@angular/core';
import { environment } from '../../environments/environment';
import { AudioDownloadFormat, AudioDownloadQuality, DownloadType, isAudioDownloadFormat, isAudioDownloadQuality, isDownloadType, isVideoDownloadFormat, VideoDownloadFormat } from '../types';

export interface SavedValues {
    type: DownloadType|null;
    audioFormat: AudioDownloadFormat|null;
    audioQuality: AudioDownloadQuality|null;
    videoFormat: VideoDownloadFormat|null;
}

@Injectable({
    providedIn: 'root',
})
export class LocalStorageService {
    public initialise(): void {
        // Check the app version number in the local storage
        // Remove all unused keys if it is different from the current app version
        if (Number(globalThis.localStorage.getItem('appVersion')) !== environment.appVersion) {
            this.removeUnusedKeys();
            // Save the app version number
            globalThis.localStorage.setItem('appVersion', `${environment.appVersion}`);
        }
    }

    protected removeUnusedKeys(): void {
        const possibleKeys: Array<keyof SavedValues> = [
            'type',
            'audioFormat',
            'audioQuality',
            'videoFormat',
        ];
        for (let i = 0; i < globalThis.localStorage.length; i++) {
            const currentKey = <string>globalThis.localStorage.key(i);
            // console.log('current key:', currentKey);
            if (!possibleKeys.includes(<any>currentKey)) {
                // console.log('deprecated key:', currentKey);
                globalThis.localStorage.removeItem(currentKey);
            }
        }
    }

    public load(): SavedValues {
        const typeFromLocalStorage = globalThis.localStorage.getItem('type');
        const type = isDownloadType(typeFromLocalStorage) ? typeFromLocalStorage : null;
        const audioFormatFromLocalStorage = globalThis.localStorage.getItem('audioFormat');
        const audioFormat = isAudioDownloadFormat(audioFormatFromLocalStorage) ? audioFormatFromLocalStorage : null;
        const audioQualityFromLocalStorage = globalThis.localStorage.getItem('audioQuality');
        const audioQuality = isAudioDownloadQuality(audioQualityFromLocalStorage) ? audioQualityFromLocalStorage : null;
        const videoFormatFromLocalStorage = globalThis.localStorage.getItem('videoFormat');
        const videoFormat = isVideoDownloadFormat(videoFormatFromLocalStorage) ? videoFormatFromLocalStorage : null;
        return {type, audioFormat, audioQuality, videoFormat};
    }

    public save(savedValues: Partial<SavedValues>): void {
        if (savedValues.type != null) {
            globalThis.localStorage.setItem('type', savedValues.type);
        }
        if (savedValues.audioFormat != null) {
            globalThis.localStorage.setItem('audioFormat', savedValues.audioFormat);
        }
        if (savedValues.audioQuality != null) {
            globalThis.localStorage.setItem('audioQuality', savedValues.audioQuality);
        }
        if (savedValues.videoFormat != null) {
            globalThis.localStorage.setItem('videoFormat', savedValues.videoFormat);
        }
    }
}
