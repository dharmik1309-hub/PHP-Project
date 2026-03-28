(function (window) {
    'use strict';

    /* npm package has no /weights; use repo weights via jsDelivr GH */
    var FACE_MODEL_BASE = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';
    var faceModelsReady = false;

    window.FaceAuth = {
        modelsLoaded: function () {
            return faceModelsReady;
        },

        loadModels: async function (statusEl) {
            if (faceModelsReady) {
                return true;
            }
            if (typeof faceapi === 'undefined') {
                throw new Error('face-api.js not loaded');
            }
            if (statusEl) {
                statusEl.textContent = 'Loading face recognition models (one-time download)…';
            }
            await faceapi.nets.tinyFaceDetector.loadFromUri(FACE_MODEL_BASE);
            await faceapi.nets.faceLandmark68Net.loadFromUri(FACE_MODEL_BASE);
            await faceapi.nets.faceRecognitionNet.loadFromUri(FACE_MODEL_BASE);
            faceModelsReady = true;
            if (statusEl) {
                statusEl.textContent = 'Ready. Camera can be started.';
            }
            return true;
        },

        startCamera: async function (videoEl) {
            var stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: 640, height: 480 },
                audio: false
            });
            videoEl.srcObject = stream;
            return stream;
        },

        stopCamera: function (videoEl) {
            if (videoEl && videoEl.srcObject) {
                videoEl.srcObject.getTracks().forEach(function (t) {
                    t.stop();
                });
                videoEl.srcObject = null;
            }
        },

        captureDescriptor: async function (videoEl) {
            if (!faceModelsReady) {
                throw new Error('Models not loaded');
            }
            var det = await faceapi
                .detectSingleFace(videoEl, new faceapi.TinyFaceDetectorOptions({ scoreThreshold: 0.45, inputSize: 416 }))
                .withFaceLandmarks()
                .withFaceDescriptor();
            if (!det) {
                return null;
            }
            return Array.from(det.descriptor);
        }
    };
})(window);
