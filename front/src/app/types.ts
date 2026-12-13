export type DownloadType = 'audio' | 'video';

export function getAllDownloadType(): DownloadType[] {
    return ['audio', 'video'];
}

export function isDownloadType(obj: any): obj is DownloadType {
    return getAllDownloadType().includes(obj);
}


export type AudioDownloadFormat = 'mp3' | 'm4a' | 'flac' | 'wav' | 'aac' | 'alac' | 'opus' | 'vorbis';

export function getAllAudioDownloadFormats(): AudioDownloadFormat[] {
    return ['mp3', 'm4a', 'flac', 'wav', 'aac', 'alac', 'opus', 'vorbis'];
}

export function isAudioDownloadFormat(obj: any): obj is AudioDownloadFormat {
    return getAllAudioDownloadFormats().includes(obj);
}


export type AudioDownloadQuality = 'best' | 'good' | 'average' | 'poor';

export function getAllAudioDownloadQualities(): AudioDownloadQuality[] {
    return ['best', 'good', 'average', 'poor'];
}

export function isAudioDownloadQuality(obj: any): obj is AudioDownloadQuality {
    return getAllAudioDownloadQualities().includes(obj);
}


export type VideoDownloadFormat = 'avi' | 'flv' | 'gif' | 'mkv' | 'mov' | 'mp4' | 'webm';

export function getAllVideoDownloadFormats(): VideoDownloadFormat[] {
    return ['avi', 'flv', 'gif', 'mkv', 'mov', 'mp4', 'webm'];
}

export function isVideoDownloadFormat(obj: any): obj is VideoDownloadFormat {
    return getAllVideoDownloadFormats().includes(obj);
}


export type DownloadState = 'waiting' | 'running' | 'failed' | 'succeeded';

export function getAllDownloadStates(): DownloadState[] {
    return ['waiting', 'running', 'failed', 'succeeded'];
}

export function isDownloadState(obj: any): obj is DownloadState {
    return getAllDownloadStates().includes(obj);
}
