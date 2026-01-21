<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

const emit = defineEmits<{
    capture: [imageData: string];
    close: [];
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const canvasRef = ref<HTMLCanvasElement | null>(null);
const stream = ref<MediaStream | null>(null);
const isReady = ref(false);
const error = ref('');
const capturedImage = ref<string | null>(null);

async function startCamera() {
    try {
        stream.value = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'environment', // Back camera on mobile
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        });
        
        if (videoRef.value) {
            videoRef.value.srcObject = stream.value;
            await videoRef.value.play();
            isReady.value = true;
        }
    } catch (err: any) {
        error.value = 'Camera access denied. Please enable camera permissions.';
        console.error('Camera error:', err);
    }
}

function capturePhoto() {
    if (!videoRef.value || !canvasRef.value) return;
    
    const video = videoRef.value;
    const canvas = canvasRef.value;
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    const ctx = canvas.getContext('2d');
    if (ctx) {
        ctx.drawImage(video, 0, 0);
        capturedImage.value = canvas.toDataURL('image/jpeg', 0.8);
    }
}

function confirmCapture() {
    if (capturedImage.value) {
        emit('capture', capturedImage.value);
        stopCamera();
    }
}

function retake() {
    capturedImage.value = null;
}

function stopCamera() {
    if (stream.value) {
        stream.value.getTracks().forEach(track => track.stop());
        stream.value = null;
    }
}

function closeCamera() {
    stopCamera();
    emit('close');
}

onMounted(() => {
    startCamera();
});

onUnmounted(() => {
    stopCamera();
});
</script>

<template>
    <div class="fixed inset-0 bg-black/95 z-50 flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between p-4 bg-slate-900/80 backdrop-blur">
            <h3 class="text-white font-bold text-lg">📷 Capture Photo</h3>
            <button @click="closeCamera" class="text-white/70 hover:text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Camera View / Captured Image -->
        <div class="flex-1 relative overflow-hidden flex items-center justify-center">
            <!-- Error State -->
            <div v-if="error" class="text-center p-8">
                <div class="text-5xl mb-4">📵</div>
                <p class="text-red-400 mb-4">{{ error }}</p>
                <button @click="startCamera" class="btn-primary">Try Again</button>
            </div>

            <!-- Loading State -->
            <div v-else-if="!isReady && !capturedImage" class="text-center">
                <div class="animate-spin w-12 h-12 border-4 border-[#1A8CBA] border-t-transparent rounded-full mx-auto mb-4"></div>
                <p class="text-slate-400">Initializing camera...</p>
            </div>

            <!-- Video Feed -->
            <video 
                v-show="isReady && !capturedImage"
                ref="videoRef" 
                autoplay 
                playsinline
                class="w-full h-full object-cover"
            ></video>

            <!-- Captured Image Preview -->
            <img 
                v-if="capturedImage"
                :src="capturedImage" 
                alt="Captured" 
                class="w-full h-full object-contain"
            />

            <!-- Hidden Canvas -->
            <canvas ref="canvasRef" class="hidden"></canvas>

            <!-- Crosshair Overlay -->
            <div v-if="isReady && !capturedImage" class="absolute inset-0 pointer-events-none">
                <div class="absolute inset-8 border-2 border-white/30 rounded-2xl"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-20 h-20 border-2 border-[#1A8CBA] rounded-lg"></div>
            </div>
        </div>

        <!-- Controls -->
        <div class="p-6 bg-slate-900/80 backdrop-blur">
            <div v-if="!capturedImage" class="flex justify-center">
                <button 
                    @click="capturePhoto"
                    :disabled="!isReady"
                    class="w-20 h-20 rounded-full bg-white flex items-center justify-center transition-transform active:scale-95 disabled:opacity-50"
                >
                    <div class="w-16 h-16 rounded-full border-4 border-slate-900"></div>
                </button>
            </div>
            <div v-else class="flex gap-4 justify-center">
                <button @click="retake" class="btn-secondary flex-1 max-w-40">
                    🔄 Retake
                </button>
                <button @click="confirmCapture" class="btn-primary flex-1 max-w-40">
                    ✓ Use Photo
                </button>
            </div>
        </div>

        <!-- Instructions -->
        <p class="text-center text-slate-400 text-sm pb-4">
            {{ capturedImage ? 'Review your photo' : 'Position the item and tap to capture' }}
        </p>
    </div>
</template>
