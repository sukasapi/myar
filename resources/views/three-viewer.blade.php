@extends('layouts.app')

@section('title', isset($modelData) ? $modelData->title . ' - Three.js Viewer' : 'Three.js Viewer - 3D & AR Viewer')

@section('content')
<!-- Three.js Container -->
<div id="three-container" class="relative w-full h-screen overflow-hidden bg-white">
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="loading-overlay">
        <div class="text-center">
            <div class="loading-spinner"></div>
            <p class="mt-4 text-gray-600">Memuat model 3D...</p>
        </div>
    </div>
    
    <!-- Three.js Canvas -->
    <canvas id="three-canvas"></canvas>
    
    <!-- Controls Info -->
    <div id="controls-info" class="controls-info">
        <div class="font-semibold mb-2">Kontrol:</div>
        <div>• Klik & drag: Rotasi</div>
        <div>• Scroll: Zoom</div>
        <div>• Klik kanan & drag: Pan</div>
        <div>• Double click: Reset view</div>
    </div>
    
    <!-- Error Message (hidden by default) -->
    <div id="error-message" class="error-message" style="display: none;">
        <h3 class="text-lg font-semibold mb-2">Error Memuat Model</h3>
        <p class="text-sm">File model tidak dapat dimuat. Pastikan file model ada dan dapat diakses.</p>
    </div>
</div>

<!-- Navigation Links -->
<div class="absolute top-4 right-4 z-50">
    <a href="{{ route('gallery') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm transition-colors mr-2">
        🎮 Gallery
    </a>
    <a href="{{ route('viewer', isset($modelData) ? $modelData->id : '') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
        Model Viewer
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
    /* Three.js Specific Styles */
    #three-container {
        position: relative;
        width: 100%;
        height: 100vh;
        overflow: hidden;
        background: white;
    }
    
    #three-canvas {
        display: block;
        width: 100%;
        height: 100%;
        cursor: grab;
    }
    
    #three-canvas:active {
        cursor: grabbing;
    }
    
    /* Loading Overlay untuk Three.js */
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    
    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #3b82f6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Controls Info untuk Three.js */
    .controls-info {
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
    
    .controls-info .font-semibold {
        font-weight: 600;
        margin-bottom: 8px;
        color: #fbbf24;
    }
    
    .controls-info div {
        margin-bottom: 4px;
        line-height: 1.4;
    }
    
    /* Error Message */
    .error-message {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fee;
        color: #c33;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        max-width: 400px;
        z-index: 1000;
        border: 1px solid #fcc;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .error-message h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .error-message p {
        font-size: 14px;
        line-height: 1.4;
    }
    
    @media (max-width: 768px) {
        .controls-info {
            bottom: 15px;
            left: 15px;
            padding: 12px;
            font-size: 13px;
            max-width: 200px;
        }
        
        .error-message {
            margin: 0 20px;
            max-width: calc(100% - 40px);
        }
    }
</style>
@endpush

@push('scripts')
<!-- Three.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<script>
// 3D & AR Viewer - Three.js Implementation
// Setup scene, camera, renderer, dan controls untuk Three.js

class ThreeViewer {
    constructor() {
        this.container = document.getElementById('three-container');
        this.canvas = document.getElementById('three-canvas');
        this.loadingOverlay = document.getElementById('loading-overlay');
        this.errorMessage = document.getElementById('error-message');
        this.controlsInfo = document.getElementById('controls-info');
        
        // Three.js objects
        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.controls = null;
        this.model = null;
        this.clock = new THREE.Clock();
        
        // Animation
        this.animationId = null;
        
        // Model path
        this.modelPath = '{{ isset($modelData) ? asset($modelData->model_path) : asset("assets/fashion_bethm_3drender.glb") }}';
        
        // Debug: log model path
        console.log('Model path:', this.modelPath);
        console.log('Model data available:', {{ isset($modelData) ? 'true' : 'false' }});
        @if(isset($modelData))
        console.log('Model data:', @json($modelData));
        @endif
        
        this.init();
    }

    // Inisialisasi Three.js scene
    init() {
        try {
            this.setupScene();
            this.setupCamera();
            this.setupRenderer();
            this.setupLighting();
            this.setupControls();
            this.loadModel();
            this.setupEventListeners();
            this.animate();
            
            // Show controls info
            this.showControlsInfo();
            
        } catch (error) {
            console.error('Error initializing Three.js viewer:', error);
            this.showError('Error menginisialisasi viewer 3D');
        }
    }

    // Setup scene
    setupScene() {
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0xffffff); // Background putih
    }

    // Setup camera
    setupCamera() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;
        
        this.camera = new THREE.PerspectiveCamera(
            75, // FOV
            width / height, // Aspect ratio
            0.1, // Near plane
            1000 // Far plane
        );
        
        // Posisi camera
        this.camera.position.set(0, 0, 5);
    }

    // Setup renderer
    setupRenderer() {
        this.renderer = new THREE.WebGLRenderer({
            canvas: this.canvas,
            antialias: true,
            alpha: false
        });
        
        this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
        this.renderer.setPixelRatio(window.devicePixelRatio);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.outputEncoding = THREE.sRGBEncoding;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.0;
    }

    // Setup lighting
    setupLighting() {
        // Hemisphere light untuk ambient lighting
        const hemisphereLight = new THREE.HemisphereLight(0xffffff, 0x444444, 0.6);
        hemisphereLight.position.set(0, 20, 0);
        this.scene.add(hemisphereLight);

        // Directional light untuk main lighting
        const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
        directionalLight.position.set(10, 10, 5);
        directionalLight.castShadow = true;
        
        // Shadow settings
        directionalLight.shadow.mapSize.width = 2048;
        directionalLight.shadow.mapSize.height = 2048;
        directionalLight.shadow.camera.near = 0.5;
        directionalLight.shadow.camera.far = 50;
        directionalLight.shadow.camera.left = -10;
        directionalLight.shadow.camera.right = 10;
        directionalLight.shadow.camera.top = 10;
        directionalLight.shadow.camera.bottom = -10;
        
        this.scene.add(directionalLight);

        // Point light untuk additional lighting
        const pointLight = new THREE.PointLight(0xffffff, 0.5, 100);
        pointLight.position.set(-10, 10, -10);
        this.scene.add(pointLight);
    }

    // Setup orbit controls
    setupControls() {
        this.controls = new THREE.OrbitControls(this.camera, this.renderer.domElement);
        
        // Control settings
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.05;
        this.controls.enableZoom = true;
        this.controls.enablePan = true;
        this.controls.enableRotate = true;
        
        // Zoom limits
        this.controls.minDistance = 1;
        this.controls.maxDistance = 20;
        
        // Rotation limits
        this.controls.maxPolarAngle = Math.PI;
        this.controls.minPolarAngle = 0;
        
        // Pan limits
        this.controls.maxAzimuthAngle = Infinity;
        this.controls.minAzimuthAngle = -Infinity;
        
        // Auto rotate (optional)
        this.controls.autoRotate = false;
        this.controls.autoRotateSpeed = 0.5;
        
        // Double click to reset
        this.controls.addEventListener('dblclick', () => {
            this.resetCamera();
        });
    }

    // Load 3D model
    loadModel() {
        const loader = new THREE.GLTFLoader();
        
        console.log('Loading model from:', this.modelPath);
        
        loader.load(
            this.modelPath,
            (gltf) => {
                console.log('Model loaded successfully');
                this.onModelLoaded(gltf);
            },
            (progress) => {
                if (progress.total > 0) {
                    console.log('Loading progress:', (progress.loaded / progress.total * 100) + '%');
                }
                this.onLoadingProgress(progress);
            },
            (error) => {
                console.error('Error loading model:', error);
                this.onModelError(error);
            }
        );
    }

    // Handle model loaded
    onModelLoaded(gltf) {
        this.model = gltf.scene;
        
        // Enable shadows
        this.model.traverse((child) => {
            if (child.isMesh) {
                child.castShadow = true;
                child.receiveShadow = true;
            }
        });
        
        // Center and scale model
        this.centerAndScaleModel();
        
        // Add to scene
        this.scene.add(this.model);
        
        // Hide loading overlay
        this.hideLoading();
        
        console.log('Model added to scene');
    }

    // Center and scale model
    centerAndScaleModel() {
        if (!this.model) return;
        
        // Calculate bounding box
        const box = new THREE.Box3().setFromObject(this.model);
        const center = box.getCenter(new THREE.Vector3());
        const size = box.getSize(new THREE.Vector3());
        
        // Center the model
        this.model.position.sub(center);
        
        // Scale model to fit in view
        const maxDimension = Math.max(size.x, size.y, size.z);
        const scale = 3 / maxDimension; // Scale to fit in 3 units
        this.model.scale.setScalar(scale);
        
        // Adjust camera position based on model size
        const distance = maxDimension * 2;
        this.camera.position.set(distance, distance * 0.5, distance);
        this.controls.target.set(0, 0, 0);
        this.controls.update();
    }

    // Handle loading progress
    onLoadingProgress(progress) {
        if (progress.lengthComputable) {
            const percentComplete = progress.loaded / progress.total * 100;
            console.log('Loading progress:', percentComplete + '%');
        }
    }

            // Handle model error
            onModelError(error) {
                console.error('Error loading model:', error);
                console.error('Model path:', this.modelPath);
                this.hideLoading();
                
                let errorMessage = 'File model tidak dapat dimuat. ';
                if (error.message) {
                    errorMessage += 'Error: ' + error.message;
                } else {
                    errorMessage += 'Pastikan file model ada dan dapat diakses.';
                }
                
                this.showError(errorMessage);
            }

    // Show loading overlay
    showLoading() {
        if (this.loadingOverlay) {
            this.loadingOverlay.style.display = 'flex';
        }
    }

    // Hide loading overlay
    hideLoading() {
        if (this.loadingOverlay) {
            this.loadingOverlay.style.display = 'none';
        }
    }

    // Show error message
    showError(message) {
        if (this.errorMessage) {
            this.errorMessage.querySelector('p').textContent = message;
            this.errorMessage.style.display = 'block';
        }
    }

    // Hide error message
    hideError() {
        if (this.errorMessage) {
            this.errorMessage.style.display = 'none';
        }
    }

    // Show controls info
    showControlsInfo() {
        if (this.controlsInfo) {
            setTimeout(() => {
                this.controlsInfo.style.display = 'block';
                
                // Auto hide setelah 5 detik
                setTimeout(() => {
                    this.controlsInfo.style.display = 'none';
                }, 5000);
            }, 1000);
        }
    }

    // Reset camera position
    resetCamera() {
        if (this.model) {
            this.centerAndScaleModel();
        } else {
            this.camera.position.set(0, 0, 5);
            this.controls.target.set(0, 0, 0);
            this.controls.update();
        }
    }

    // Setup event listeners
    setupEventListeners() {
        // Window resize
        window.addEventListener('resize', () => {
            this.handleResize();
        });

        // Orientation change untuk mobile
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.handleResize();
            }, 100);
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (event) => {
            this.handleKeyDown(event);
        });
    }

    // Handle window resize
    handleResize() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;
        
        // Update camera
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        
        // Update renderer
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(window.devicePixelRatio);
    }

    // Handle keyboard input
    handleKeyDown(event) {
        switch (event.key) {
            case 'r':
            case 'R':
                this.resetCamera();
                break;
            case ' ':
                event.preventDefault();
                this.controls.autoRotate = !this.controls.autoRotate;
                break;
        }
    }

    // Animation loop
    animate() {
        this.animationId = requestAnimationFrame(() => {
            this.animate();
        });

        const deltaTime = this.clock.getDelta();
        
        // Update controls
        if (this.controls) {
            this.controls.update();
        }

        // Render scene
        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    // Cleanup
    dispose() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
        
        if (this.renderer) {
            this.renderer.dispose();
        }
        
        if (this.controls) {
            this.controls.dispose();
        }
    }
}

// Inisialisasi ketika DOM ready
document.addEventListener('DOMContentLoaded', () => {
    // Check if Three.js is loaded
    if (typeof THREE === 'undefined') {
        console.error('Three.js tidak dimuat. Pastikan script Three.js sudah diinclude.');
        document.getElementById('error-message').style.display = 'block';
        return;
    }
    
    // Check if GLTFLoader is available
    if (typeof THREE.GLTFLoader === 'undefined') {
        console.error('GLTFLoader tidak dimuat. Pastikan script GLTFLoader sudah diinclude.');
        document.getElementById('error-message').style.display = 'block';
        return;
    }
    
    // Check if OrbitControls is available
    if (typeof THREE.OrbitControls === 'undefined') {
        console.error('OrbitControls tidak dimuat. Pastikan script OrbitControls sudah diinclude.');
        document.getElementById('error-message').style.display = 'block';
        return;
    }
    
    // Initialize viewer
    new ThreeViewer();
});

// Fallback untuk browser lama
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        // Same initialization code as above
    });
} else {
    // DOM already loaded, initialize immediately
    if (typeof THREE !== 'undefined' && typeof THREE.GLTFLoader !== 'undefined' && typeof THREE.OrbitControls !== 'undefined') {
        new ThreeViewer();
    }
}
</script>
@endpush
