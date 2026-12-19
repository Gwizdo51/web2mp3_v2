import { Component, inject, model, OnInit, signal } from '@angular/core';
import { disabled, form, FormField, FormRoot, hidden, pattern, required } from '@angular/forms/signals';
import { RequestFormModel } from '../../../models/request-form-model';
import { LucideCircleAlert, LucideLoaderCircle, } from '@lucide/angular';
import { DownloadService } from '../../../services/download-service';
import { firstValueFrom } from 'rxjs';
import { HttpErrorResponse } from '@angular/common/http';
import { Download } from '../../../models/download';
import { getAllAudioDownloadFormats, getAllAudioDownloadQualities, getAllDownloadTypes, getAllVideoDownloadFormats } from '../../../types';
import { LocalStorageService } from '../../../services/local-storage-service';

@Component({
    selector: 'app-form',
    imports: [FormField, FormRoot, LucideCircleAlert, LucideLoaderCircle],
    templateUrl: './form.html',
    styleUrl: './form.css',
})
export class Form implements OnInit {
    public readonly download = model.required<Download|null>();
    protected readonly requestModel = signal(new RequestFormModel());
    protected readonly audioFormats = getAllAudioDownloadFormats();
    protected readonly audioQualities = getAllAudioDownloadQualities();
    protected readonly videoFormats = getAllVideoDownloadFormats();
    protected readonly downloadTypes = getAllDownloadTypes();
    protected readonly downloadService = inject(DownloadService);
    protected readonly localStorageService = inject(LocalStorageService);
    protected readonly modelForm = form(
        this.requestModel,
        (schemaPath) => {
            required(schemaPath.link, {message: 'The download link is required'});
            pattern(
                schemaPath.link,
                /^https?:\/\/(www\.)?[-a-zA-Z0-9@:%._\+~#=]{1,256}\.[a-zA-Z0-9()]{1,6}\b([-a-zA-Z0-9()!@:%_\+.~#?&\/\/=]*)$/,
                {message: 'The download link must be a valid URL'},
            );
            disabled(schemaPath.videoFormat, ({valueOf}) => valueOf(schemaPath.type) === 'audio');
        },
        {
            submission: {
                action: async (field) => {
                    try {
                        // send the request to the API and await its response
                        const response = await firstValueFrom(this.downloadService.postDownloadRequest(field().value()));
                        console.log('API response:', response);
                        this.localStorageService.save({
                            type: field().value().type,
                            audioFormat: field().value().audioFormat,
                            audioQuality: field().value().audioQuality,
                            videoFormat: field().value().videoFormat,
                        });
                        this.download.set(response);
                        return;
                    }
                    catch (err: any) {
                        if (err instanceof HttpErrorResponse && err.status === 422) {
                            const linkViolations: any[] = [];
                            err.error.violations.forEach((violation: any) => {
                                if (violation.propertyPath === 'link') {
                                    linkViolations.push({
                                        kind: 'validationError',
                                        message: violation.message,
                                        fieldTree: field.link,
                                    });
                                }
                            });
                            return linkViolations;
                        }
                        else {
                            console.error('unkown server error', err);
                            return {
                                kind: 'serverError',
                                message: 'Unknown error when submitting form',
                            };
                        }
                    }
                },
                onInvalid: () => {
                    this.modelForm.link().markAsDirty();
                },
            },
        },
    );

    public ngOnInit(): void {
        // load the saved parameters from the local storage
        const savedValues = this.localStorageService.load();
        const newRequestModel = new RequestFormModel();
        newRequestModel.type = savedValues.type ?? newRequestModel.type;
        newRequestModel.audioFormat = savedValues.audioFormat ?? newRequestModel.audioFormat;
        newRequestModel.audioQuality = savedValues.audioQuality ?? newRequestModel.audioQuality;
        newRequestModel.videoFormat = savedValues.videoFormat ?? newRequestModel.videoFormat;
        this.requestModel.set(newRequestModel);
    }

    public reset() {
        this.requestModel.set(new RequestFormModel());
        this.modelForm().reset();
    }
}
