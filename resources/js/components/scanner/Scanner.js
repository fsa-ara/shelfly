import { BrowserMultiFormatReader } from '@zxing/browser';
import { BarcodeFormat, DecodeHintType } from '@zxing/library';
import { buildScanner } from './helpers/builders';
import { getAreaDim, getMediaDim } from './helpers/dimensions';

export class Scanner {
    #scanner;
    #scannerArea;
    #scannerMedia;
    #scannerTrigger;
    #scannerResult;
    #editTrigger;
    #flashTrigger;

    #barcodeFormat;
    #detectingScope;

    #videoTrack;
    #scanController;

    constructor() {
        const MEDIA_DEVICES_SUPPORTED = 'mediaDevices' in navigator;
        const IS_TOUCH_DEVICE = navigator.maxTouchPoints > 0;

        this.#scanner = document.getElementById('scanner');

        if (MEDIA_DEVICES_SUPPORTED && IS_TOUCH_DEVICE && this.#scanner) {
            this.#scannerArea = document.getElementById('scanner-area');
            this.#scannerMedia = document.getElementById('scanner-media');
            this.#scannerTrigger = document.getElementById('scanner-trigger');
            this.#scannerResult = document.getElementById('scanner-result');
            this.#editTrigger = document.getElementById('edit-trigger');
            this.#flashTrigger = document.getElementById('flash-trigger');

            this.#init();
        }
    }

    #init = async () => {
        buildScanner(this.#scannerMedia, this.#scannerArea);

        this.#toggleScanner();
        this.#toggleFlash();

        this.#setBarcodeFormat();
        this.#setDetectingScope();

        await this.#requestCameraAccess();
    };

    #setBarcodeFormat = () => {
        const barcodeFormat = new Map();

        barcodeFormat.set(DecodeHintType.POSSIBLE_FORMATS, [BarcodeFormat.EAN_13]);

        this.#barcodeFormat = barcodeFormat;
    };

    #setDetectingScope = () => {
        const areaDim = getAreaDim(this.#scannerMedia, this.#scannerArea);

        const tX = (areaDim.r - areaDim.l) * 0.125;
        const tY = (areaDim.b - areaDim.t) * 0.375;

        this.#detectingScope = [
            { x: areaDim.l + tX, y: areaDim.t + tY },
            { x: areaDim.r - tX, y: areaDim.b - tY },
        ];
    };

    #setVideoTrack = async () => {
        return navigator.mediaDevices.enumerateDevices().then(async (devices) => {
            const cameras = devices.filter((device) => device.kind === 'videoinput');
            const camera = cameras[cameras.length - 1];

            return navigator.mediaDevices
                .getUserMedia({
                    video: {
                        deviceId: camera.deviceId,
                        facingMode: 'environment',
                    },
                })
                .then((stream) => {
                    this.#videoTrack = stream.getVideoTracks()[0];
                });
        });
    };

    #requestCameraAccess = async () => {
        try {
            await this.#setVideoTrack();
            await this.#startScan();
        } catch (err) {
            this.#scanner.toggleAttribute('data-opened', false);
        }
    };

    #onArea = (points) => {
        return points.every((v, i, point) => {
            return point[0].x >= this.#detectingScope[0].x && point[0].y >= this.#detectingScope[0].y && point[1].x <= this.#detectingScope[1].x && point[1].y <= this.#detectingScope[1].y;
        });
    };

    #onScan = (text) => {
        this.#scannerResult.toggleAttribute('data-opened', true);

        this.#scannerResult.querySelector('input[name=barcode').value = text;

        this.#stopScan();
    };

    #startScan = async () => {
        const reader = new BrowserMultiFormatReader(this.#barcodeFormat);
        const stream = new MediaStream([this.#videoTrack]);

        const video = this.#scannerMedia.querySelector('video');

        this.#scanController = await reader.decodeFromStream(stream, video, (res, err, ctrl) => {
            try {
                const points = this.#fixCoodinatePoints(video, res.getResultPoints());

                if (res && this.#onArea(points)) {
                    this.#onScan(res.getText());
                }
            } catch (err) {
                console.error(err);
            }
        });
    };

    #stopScan = () => {
        this.#videoTrack.stop();
        this.#scanController.stop();
    };

    #fixCoodinatePoints = (video, points) => {
        const mediaDim = getMediaDim(this.#scannerMedia);

        const { mW, mH } = { mW: mediaDim.w, mH: mediaDim.h };
        const { vW, vH } = { vW: video.videoWidth, vH: video.videoHeight };

        const scale = Math.max(mW / vW, mH / vH);

        const offsetX = (vW * scale - mW) / 2;

        return [
            { x: points[0].x * scale - offsetX, y: points[0].y * scale },
            { x: points[1].x * scale - offsetX, y: points[1].y * scale },
        ];
    };

    #toggleFlash = () => {
        this.#flashTrigger.addEventListener('pointerup', async () => {
            await this.#videoTrack.applyConstraints({
                advanced: [{ torch: !this.#videoTrack.getSettings().torch }],
            });
        });
    };

    #toggleScanner = () => {
        [this.#scannerTrigger, this.#editTrigger].forEach((trigger) => {
            trigger.addEventListener('pointerup', () => this.#scanner.toggleAttribute('data-opened', !this.#scanner.hasAttribute('data-opened')));
        });

        this.#editTrigger.addEventListener('pointerup', () => {
            this.#stopScan();
        });

        this.#scannerTrigger.addEventListener('pointerup', async () => {
            await this.#requestCameraAccess();
        });

        this.#scannerResult.querySelector('button[type=button]').addEventListener('pointerup', async () => {
            this.#scannerResult.toggleAttribute('data-opened', false);

            this.#scannerResult.querySelector('input[name=barcode').value = '';

            await this.#requestCameraAccess();
        });
    };
}
