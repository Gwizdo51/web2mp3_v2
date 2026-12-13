import { HttpClient } from '@angular/common/http';
import { inject, Injectable } from '@angular/core';
import { RequestFormModel } from '../models/request-form-model';
import { map, Observable } from 'rxjs';
import { environment } from '../../environments/environment';
import { Download } from '../models/download';

@Injectable({
    providedIn: 'root',
})
export class DownloadService {
    protected readonly http = inject(HttpClient);
    protected readonly options = {
        headers: {
            'Content-Type': 'application/ld+json',
            'accept': 'application/ld+json',
        },
    };
    protected readonly audioDownloadEndpoint = `${environment.apiUrl}/api/download_request/audio`;
    protected readonly videoDownloadEndpoint = `${environment.apiUrl}/api/download_request/video`;

    public postDownloadRequest(requestFormModel: RequestFormModel): Observable<Download> {
        let endpoint, body;
        if (requestFormModel.type === 'audio') {
            endpoint = this.audioDownloadEndpoint;
            body = {
                link: requestFormModel.link,
                format: requestFormModel.audioFormat,
                quality: requestFormModel.audioQuality,
            };
        }
        else {
            endpoint = this.videoDownloadEndpoint;
            body = {
                link: requestFormModel.link,
                format: requestFormModel.videoFormat,
            };
        }
        return this.http.post<Partial<Download>>(
            endpoint,
            body,
            this.options,
        ).pipe(map((downloadResponse) => new Download(downloadResponse)));
    }

    public getHubEventSource(id: string): EventSource {
        const hub = new URL(`${environment.apiUrl}/.well-known/mercure`);
        hub.searchParams.append('match', `${environment.apiUrl}/downloads/${id}`);
        return new EventSource(hub);
    }

    public getFileUrl(download: Download): string {
        return `${environment.apiUrl}/storage/${download.id}/${download.fileName}`;
    }
}
