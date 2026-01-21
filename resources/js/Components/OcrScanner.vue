<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import Tesseract from 'tesseract.js';

const emit = defineEmits<{
    extracted: [data: { text: string; fields: Record<string, string> }];
    close: [];
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const canvasRef = ref<HTMLCanvasElement | null>(null);
const stream = ref<MediaStream | null>(null);
const capturedImage = ref<string | null>(null);
const isProcessing = ref(false);
const progress = ref(0);
const extractedText = ref('');
const extractedFields = ref<Record<string, string>>({});
const error = ref('');
const mode = ref<'camera' | 'upload'>('upload'); // Default to upload for testing
const cameraReady = ref(false);

async function startCamera() {
    try {
        stream.value = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment', width: { ideal: 1920 }, height: { ideal: 1080 } },
            audio: false
        });
        if (videoRef.value) {
            videoRef.value.srcObject = stream.value;
            await videoRef.value.play();
            cameraReady.value = true;
        }
    } catch (err) {
        error.value = 'Camera not available. Please use file upload.';
        mode.value = 'upload';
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
        capturedImage.value = canvas.toDataURL('image/jpeg', 0.9);
        stopCamera();
    }
}

function handleFileUpload(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            capturedImage.value = e.target?.result as string;
            stopCamera();
        };
        reader.readAsDataURL(file);
    }
}

function stopCamera() {
    if (stream.value) {
        stream.value.getTracks().forEach(track => track.stop());
        stream.value = null;
    }
    cameraReady.value = false;
}

async function processImage() {
    if (!capturedImage.value) return;
    isProcessing.value = true;
    progress.value = 0;
    error.value = '';

    try {
        const result = await Tesseract.recognize(capturedImage.value, 'eng', {
            logger: (m) => {
                if (m.status === 'recognizing text') {
                    progress.value = Math.round(m.progress * 100);
                }
            }
        });

        extractedText.value = result.data.text;
        extractedFields.value = parseFields(result.data.text);
    } catch (err) {
        error.value = 'Failed to process image. Please try again.';
    } finally {
        isProcessing.value = false;
    }
}

function parseFields(text: string): Record<string, string> {
    const fields: Record<string, string> = {};
    
    // PO/Voucher/Reference Number patterns (RMG-3037 format)
    const poPatterns = [
        /(?:Voucher\s*No\.?|Reference\s*No\.?\s*&?\s*Date\.?|PO\s*No\.?|P\.?O\.?\s*#?|Purchase\s*Order\s*#?)[:\s]*([A-Z]{2,4}[-]?\d{3,6})/i,
        /\b(RMG[-]?\d{3,6})\b/i,
        /\b(PO[-]?\d{4,8})\b/i,
    ];
    for (const pattern of poPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.po_number = match[1].trim();
            break;
        }
    }
    
    // Work Order patterns
    const woPatterns = [
        /(?:WO|W\.O\.|Work\s*Order)[\s:#-]*([A-Z0-9-]+)/i,
        /\b(WO[-]?\d{4,8})\b/i,
    ];
    for (const pattern of woPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.work_order = match[1].trim();
            break;
        }
    }
    
    // Batch/Lot Number patterns
    const batchPatterns = [
        /(?:Batch|Lot)[\s:#-]*([A-Z0-9-]+)/i,
        /\b(BATCH[-]?\d{3,6})\b/i,
        /\b(LOT[-]?\d{3,6})\b/i,
    ];
    for (const pattern of batchPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.batch_number = match[1].trim();
            break;
        }
    }
    
    // Quantity patterns - look for numbers with Pcs, pcs, pieces, units, etc.
    const qtyPatterns = [
        /(?:Qty|Quantity)[:\s]*([0-9,]+(?:\.\d+)?)/i,
        /\b(\d{1,3}(?:,\d{3})*)\s*(?:Pcs|pcs|Nos|nos|pieces?|units?)\b/i,
        /(?:Quantity|Qty)[^0-9]*(\d+)/i,
    ];
    for (const pattern of qtyPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.quantity = match[1].replace(/,/g, '').trim();
            break;
        }
    }
    
    // Date patterns - multiple formats including 2-Aug-22, 02/08/2022, etc.
    const datePatterns = [
        /(?:Dated?)[:\s]*(\d{1,2}[-\/]\w{3}[-\/]\d{2,4})/i,  // 2-Aug-22
        /(?:Dated?)[:\s]*(\d{1,2}[-\/]\d{1,2}[-\/]\d{2,4})/i,  // 02/08/2022
        /\b(\d{1,2}[-]\w{3}[-]\d{2,4})\b/i,  // 2-Aug-22 standalone
        /\b(\d{1,2}[\/]\d{1,2}[\/]\d{2,4})\b/,  // DD/MM/YYYY
    ];
    for (const pattern of datePatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.date = match[1].trim();
            break;
        }
    }
    
    // Product/Item/Description patterns - look for DR BIO, product names
    const productPatterns = [
        /(?:Description\s*of\s*Goods?|Product|Item|Material)[:\s]*\n?\s*(?:\d+\s+)?([A-Z][A-Z\s]{2,30}(?:STICKER|PAPER|BAG|FILM|SHEET|PRODUCT)?)/i,
        /\b(DR\s*BIO\s*[A-Z\s]+)\b/i,
        /\b(\d+\s+[A-Z][A-Z\s]+(?:STICKER|PAPER|BAG|FILM))\b/i,
    ];
    for (const pattern of productPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.product_name = match[1].replace(/^\d+\s*/, '').trim();
            break;
        }
    }
    
    // Amount/Total patterns
    const amountPatterns = [
        /(?:Total|Amount|Grand\s*Total)[:\s]*[₹Rs\.]*\s*([0-9,]+(?:\.\d{2})?)/i,
        /[₹]\s*([0-9,]+(?:\.\d{2})?)/,
        /(?:Rs\.?|INR)[:\s]*([0-9,]+(?:\.\d{2})?)/i,
    ];
    for (const pattern of amountPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.amount = match[1].replace(/,/g, '').trim();
            break;
        }
    }
    
    // GSTIN patterns
    const gstinMatch = text.match(/GSTIN[\/]?U?I?N?[:\s]*([0-9A-Z]{15})/i);
    if (gstinMatch) fields.gstin = gstinMatch[1];
    
    // Supplier/Vendor name
    const supplierPatterns = [
        /(?:Supplier|Vendor|Bill\s*from)[:\s]*\n?\s*([A-Z][A-Za-z\s]+(?:ENTERPRISES?|INDUSTRIES?|PVT\.?\s*LTD\.?|LIMITED)?)/i,
        /\b([A-Z]+\s+ENTERPRISES)\b/i,
    ];
    for (const pattern of supplierPatterns) {
        const match = text.match(pattern);
        if (match) {
            fields.supplier = match[1].trim();
            break;
        }
    }

    return fields;
}


function retake() {
    capturedImage.value = null;
    extractedText.value = '';
    extractedFields.value = {};
    if (mode.value === 'camera') startCamera();
}

function confirmExtraction() {
    emit('extracted', { text: extractedText.value, fields: extractedFields.value });
}

function closeScanner() {
    stopCamera();
    emit('close');
}

onMounted(() => {
    if (mode.value === 'camera') startCamera();
});

onUnmounted(() => {
    stopCamera();
});
</script>

<template>
    <div class="fixed inset-0 bg-black/95 z-50 flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between p-4 bg-slate-900/80 backdrop-blur">
            <div class="flex items-center gap-3">
                <h3 class="text-white font-bold text-lg">📄 Scan Work Order / PO</h3>
                <div class="flex gap-1">
                    <button @click="mode = 'camera'; if (!capturedImage) startCamera()" :class="['px-3 py-1 text-xs rounded-full', mode === 'camera' ? 'bg-[#1A8CBA] text-white' : 'bg-white/10 text-white/60']">📷 Camera</button>
                    <button @click="mode = 'upload'; stopCamera()" :class="['px-3 py-1 text-xs rounded-full', mode === 'upload' ? 'bg-[#1A8CBA] text-white' : 'bg-white/10 text-white/60']">📁 Upload</button>
                </div>
            </div>
            <button @click="closeScanner" class="text-white/70 hover:text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden">
            <div class="h-full grid lg:grid-cols-2 gap-4 p-4">
                <!-- Left: Camera/Image -->
                <div class="bg-slate-800 rounded-2xl overflow-hidden flex flex-col min-h-[400px]">
                    <div class="flex-1 min-h-0 relative flex items-center justify-center overflow-auto">
                        <!-- Error State -->
                        <div v-if="error && !capturedImage" class="text-center p-8">
                            <p class="text-red-400 mb-4">{{ error }}</p>
                        </div>

                        <!-- Camera View -->
                        <video v-show="mode === 'camera' && !capturedImage && cameraReady" ref="videoRef" autoplay playsinline class="w-full h-full object-cover"></video>

                        <!-- Upload View -->
                        <div v-if="mode === 'upload' && !capturedImage" class="text-center p-8">
                            <label class="cursor-pointer inline-block">
                                <div class="border-2 border-dashed border-white/30 rounded-2xl p-12 hover:border-[#1A8CBA] transition-colors">
                                    <div class="text-5xl mb-4">📁</div>
                                    <p class="text-white font-medium mb-2">Click to upload image</p>
                                    <p class="text-white/50 text-sm">JPG, PNG</p>
                                </div>
                                <input type="file" accept="image/*" class="hidden" @change="handleFileUpload" />
                            </label>
                        </div>

                        <!-- Captured Image Preview -->
                        <img v-if="capturedImage" :src="capturedImage" class="max-w-full max-h-full object-contain" />

                        <!-- Hidden Canvas -->
                        <canvas ref="canvasRef" class="hidden"></canvas>

                        <!-- Processing Overlay -->
                        <div v-if="isProcessing" class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center">
                            <div class="w-24 h-24 rounded-full border-4 border-[#1A8CBA] border-t-transparent animate-spin mb-4"></div>
                            <p class="text-white font-medium">Processing OCR...</p>
                            <p class="text-[#1A8CBA] text-2xl font-bold">{{ progress }}%</p>
                        </div>
                    </div>

                    <!-- Controls - Always visible at bottom -->
                    <div class="flex-shrink-0 p-4 bg-slate-900 border-t border-slate-700">
                        <div v-if="!capturedImage" class="flex justify-center min-h-[48px] items-center">
                            <button v-if="mode === 'camera' && cameraReady" @click="capturePhoto" class="w-16 h-16 rounded-full bg-white flex items-center justify-center">
                                <div class="w-14 h-14 rounded-full border-4 border-slate-900"></div>
                            </button>
                            <p v-else-if="mode === 'upload'" class="text-white/50 text-sm">Upload an image above to continue</p>
                        </div>
                        <div v-else class="flex gap-3 justify-center">
                            <button @click="retake" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl font-medium transition-colors">🔄 Retake</button>
                            <button @click="processImage" :disabled="isProcessing" class="px-6 py-3 bg-[#1A8CBA] hover:bg-[#1580a8] text-white rounded-xl font-medium transition-colors disabled:opacity-50">🔍 Extract Text</button>
                        </div>
                    </div>
                </div>


                <!-- Right: Extracted Data -->
                <div class="bg-slate-800 rounded-2xl p-5 overflow-y-auto">
                    <h4 class="text-white font-bold mb-4">📝 Extracted Data</h4>
                    
                    <div v-if="Object.keys(extractedFields).length > 0" class="space-y-3 mb-6">
                        <div v-for="(value, key) in extractedFields" :key="key" class="bg-slate-700 rounded-xl p-3">
                            <p class="text-white/50 text-xs uppercase mb-1">{{ key.replace('_', ' ') }}</p>
                            <p class="text-white font-medium">{{ value }}</p>
                        </div>
                    </div>
                    
                    <div v-if="extractedText" class="mb-4">
                        <p class="text-white/50 text-xs mb-2">Raw Text:</p>
                        <pre class="text-white/70 text-xs bg-slate-900 rounded-xl p-3 whitespace-pre-wrap max-h-48 overflow-y-auto">{{ extractedText }}</pre>
                    </div>

                    <div v-if="!extractedText" class="text-center py-12 text-white/40">
                        <p class="text-4xl mb-2">👆</p>
                        <p>Capture an image and click "Extract Text"</p>
                    </div>

                    <button v-if="Object.keys(extractedFields).length > 0" @click="confirmExtraction" class="btn-primary w-full mt-4">
                        ✓ Use Extracted Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
