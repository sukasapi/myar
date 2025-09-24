@extends('layouts.app')

@section('title', isset($modelData) ? $modelData->title . ' - 3D & AR Viewer' : '3D & AR Viewer - Model Viewer')

@section('content')
<!-- Model Viewer Container -->
<div class="w-full h-screen relative">
    <model-viewer 
        id="model-viewer"
        src="{{ isset($modelData) ? asset($modelData->model_path) : asset('assets/baju.glb') }}"
        alt="{{ isset($modelData) ? $modelData->title : 'Model 3D' }}"
        ar
        ar-modes="webxr scene-viewer quick-look"
        camera-controls
        touch-action="pan-y"
        shadow-intensity="1"
        environment-image="neutral"
        exposure="1"
        tone-mapping="neutral"
        class="w-full h-full">
        
        <!-- Loading Indicator -->
        <div class="loading-indicator" slot="poster">
            <div class="flex items-center justify-center h-full">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gray-900"></div>
            </div>
        </div>
        
        <!-- AR Button -->
        <button slot="ar-button" class="ar-button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2Z" fill="currentColor"/>
            </svg>
            Lihat dalam AR
        </button>
    </model-viewer>
</div>

<!-- Controls Info -->
<div id="controls-info" class="absolute bottom-4 left-4 bg-black bg-opacity-75 text-white p-3 rounded-lg text-sm hidden">
    <div class="font-semibold mb-1">Kontrol:</div>
    <div>• Klik & drag: Rotasi</div>
    <div>• Scroll: Zoom</div>
    <div>• Klik kanan & drag: Pan</div>
</div>

<!-- Navigation Links -->
<div class="absolute top-4 right-4 z-50">
    <a href="{{ route('gallery') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm transition-colors mr-2">
        🎮 Gallery
    </a>
    <a href="{{ route('three.viewer', isset($modelData) ? $modelData->id : '') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
        Three.js
    </a>
</div>

<!-- Model Info (if viewing specific model) -->
@if(isset($modelData))
<div class="absolute top-4 left-4 z-50 bg-white bg-opacity-90 p-4 rounded-lg shadow-lg max-w-sm">
    <h2 class="text-lg font-semibold mb-2">{{ $modelData->title }}</h2>
    <p class="text-sm text-gray-600 mb-2">{{ $modelData->description }}</p>
    <div class="flex flex-wrap gap-1 mb-2">
        @foreach($modelData->tags as $tag)
            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $tag }}</span>
        @endforeach
    </div>
    <div class="text-xs text-gray-500">
        <span class="mr-3">📦 {{ $modelData->file_size }}</span>
        <span class="mr-3">🔺 {{ $modelData->polygons }}</span>
        <span>🎨 {{ $modelData->textures }}</span>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    /* Model Viewer Styles */
    model-viewer {
        width: 100%;
        height: 100vh;
        background-color: white;
        --poster-color: transparent;
        --progress-bar-color: #3b82f6;
        --progress-mask: transparent;
    }

    /* AR Button Styling */
    .ar-button {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        transition: all 0.2s ease;
        z-index: 100;
    }

    .ar-button:hover {
        background: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
    }

    .ar-button:active {
        transform: translateY(0);
    }

    .ar-button svg {
        width: 20px;
        height: 20px;
    }

    /* Loading Indicator */
    .loading-indicator {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
    }

    /* Controls Info */
    #controls-info {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 15px;
        border-radius: 8px;
        font-size: 14px;
        max-width: 250px;
        z-index: 100;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    #controls-info .font-semibold {
        font-weight: 600;
        margin-bottom: 8px;
        color: #fbbf24;
    }

    #controls-info div {
        margin-bottom: 4px;
        line-height: 1.4;
    }

    @media (max-width: 768px) {
        .ar-button {
            bottom: 15px;
            right: 15px;
            padding: 10px 14px;
            font-size: 13px;
        }
        
        #controls-info {
            bottom: 15px;
            left: 15px;
            padding: 12px;
            font-size: 13px;
            max-width: 200px;
        }
    }
</style>
@endpush

@push('scripts')
<!-- Model Viewer Script -->
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>

<script>
// 3D & AR Viewer - Main JavaScript
// Deteksi mobile vs desktop dan kontrol AR

class ModelViewerController {
    constructor() {
        this.modelViewer = document.getElementById('model-viewer');
        this.controlsInfo = document.getElementById('controls-info');
        this.isMobile = this.detectMobile();
        
        this.init();
    }

    // Deteksi apakah device adalah mobile
    detectMobile() {
        const userAgent = navigator.userAgent || navigator.vendor || window.opera;
        
        // Check for mobile devices
        const mobileRegex = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i;
        const isMobileUserAgent = mobileRegex.test(userAgent);
        
        // Check for touch capability
        const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
        
        // Check screen size (mobile typically < 768px)
        const isSmallScreen = window.innerWidth < 768;
        
        return isMobileUserAgent || (isTouchDevice && isSmallScreen);
    }

    // Inisialisasi model viewer
    init() {
        if (!this.modelViewer) {
            console.error('Model viewer element tidak ditemukan');
            return;
        }

        // Setup berdasarkan device type
        if (this.isMobile) {
            this.setupMobile();
        } else {
            this.setupDesktop();
        }

        // Event listeners
        this.setupEventListeners();
        
        // Show controls info for desktop
        if (!this.isMobile) {
            this.showControlsInfo();
        }
    }

    // Setup untuk mobile (AR enabled)
    setupMobile() {
        console.log('Setup untuk mobile device - AR enabled');
        
        // Pastikan AR attributes ada
        this.modelViewer.setAttribute('ar', '');
        this.modelViewer.setAttribute('ar-modes', 'webxr scene-viewer quick-look');
        
        // Optimasi untuk mobile
        this.modelViewer.setAttribute('touch-action', 'pan-y');
        this.modelViewer.setAttribute('camera-controls', '');
        
        // Hide AR button jika tidak didukung
        this.checkARSupport();
    }

    // Setup untuk desktop (AR disabled)
    setupDesktop() {
        console.log('Setup untuk desktop device - AR disabled');
        
        // Hapus AR attributes untuk desktop
        this.modelViewer.removeAttribute('ar');
        this.modelViewer.removeAttribute('ar-modes');
        
        // Pastikan camera controls aktif
        this.modelViewer.setAttribute('camera-controls', '');
        
        // Optimasi untuk desktop
        this.modelViewer.setAttribute('touch-action', 'pan-y');
    }

    // Check AR support
    async checkARSupport() {
        try {
            // Check WebXR support
            if ('xr' in navigator) {
                const isSupported = await navigator.xr.isSessionSupported('immersive-ar');
                if (!isSupported) {
                    this.hideARButton();
                }
            } else {
                this.hideARButton();
            }
        } catch (error) {
            console.log('AR support check failed:', error);
            this.hideARButton();
        }
    }

    // Hide AR button jika tidak didukung
    hideARButton() {
        const arButton = this.modelViewer.querySelector('[slot="ar-button"]');
        if (arButton) {
            arButton.style.display = 'none';
        }
    }

    // Show controls info untuk desktop
    showControlsInfo() {
        if (this.controlsInfo) {
            setTimeout(() => {
                this.controlsInfo.classList.remove('hidden');
                
                // Auto hide setelah 5 detik
                setTimeout(() => {
                    this.controlsInfo.classList.add('hidden');
                }, 5000);
            }, 1000);
        }
    }

    // Setup event listeners
    setupEventListeners() {
        // Model loaded event
        this.modelViewer.addEventListener('load', () => {
            console.log('Model 3D berhasil dimuat');
            this.onModelLoaded();
        });

        // Model error event
        this.modelViewer.addEventListener('error', (event) => {
            console.error('Error loading model:', event.detail);
            this.onModelError(event.detail);
        });

        // AR session start
        this.modelViewer.addEventListener('ar-status', (event) => {
            console.log('AR Status:', event.detail.status);
        });

        // Resize handler
        window.addEventListener('resize', () => {
            this.handleResize();
        });

        // Orientation change untuk mobile
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.handleResize();
            }, 100);
        });
    }

    // Handle model loaded
    onModelLoaded() {
        console.log('Model berhasil dimuat dan siap ditampilkan');
        
        // Tambahkan animasi fade in jika diperlukan
        this.modelViewer.style.opacity = '1';
    }

    // Handle model error
    onModelError(error) {
        console.error('Error loading model:', error);
        
        // Tampilkan pesan error
        const errorDiv = document.createElement('div');
        errorDiv.className = 'absolute inset-0 flex items-center justify-center bg-red-100 text-red-800 p-4';
        errorDiv.innerHTML = `
            <div class="text-center">
                <h3 class="text-lg font-semibold mb-2">Error Memuat Model</h3>
                <p class="text-sm">File model tidak dapat dimuat. Pastikan file model ada.</p>
            </div>
        `;
        
        document.body.appendChild(errorDiv);
    }

    // Handle resize
    handleResize() {
        // Model viewer akan otomatis resize
        console.log('Window resized');
    }
}

// Inisialisasi ketika DOM ready
document.addEventListener('DOMContentLoaded', () => {
    new ModelViewerController();
});

// Fallback untuk browser lama
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new ModelViewerController();
    });
} else {
    new ModelViewerController();
}
</script>
@endpush
