<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three.js Viewer - 3D & AR Viewer</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: white;
        }
        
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
        }
        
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
        }
        
        .nav-links {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 100;
        }
        
        .nav-links a {
            background: #3b82f6;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-left: 8px;
            transition: all 0.2s ease;
        }
        
        .nav-links a:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>
    <!-- Three.js Container -->
    <div id="three-container">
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
    <div class="nav-links">
        <a href="/gallery">🎮 Gallery</a>
        <a href="/viewer/1">Model Viewer</a>
    </div>

    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

    <script>
        // Three.js Viewer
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
                
                // Model path - menggunakan model pertama yang tersedia
                this.modelPath = '/assets/fashion_bethm_3drender.glb';
                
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
                this.scene.background = new THREE.Color(0xffffff);
            }

            // Setup camera
            setupCamera() {
                const width = this.container.clientWidth;
                const height = this.container.clientHeight;
                
                this.camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000);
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
                // Hemisphere light
                const hemisphereLight = new THREE.HemisphereLight(0xffffff, 0x444444, 0.6);
                hemisphereLight.position.set(0, 20, 0);
                this.scene.add(hemisphereLight);

                // Directional light
                const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
                directionalLight.position.set(10, 10, 5);
                directionalLight.castShadow = true;
                this.scene.add(directionalLight);

                // Point light
                const pointLight = new THREE.PointLight(0xffffff, 0.5, 100);
                pointLight.position.set(-10, 10, -10);
                this.scene.add(pointLight);
            }

            // Setup orbit controls
            setupControls() {
                this.controls = new THREE.OrbitControls(this.camera, this.renderer.domElement);
                this.controls.enableDamping = true;
                this.controls.dampingFactor = 0.05;
                this.controls.enableZoom = true;
                this.controls.enablePan = true;
                this.controls.enableRotate = true;
                this.controls.minDistance = 1;
                this.controls.maxDistance = 20;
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
                        console.log('Loading progress:', (progress.loaded / progress.total * 100) + '%');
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
                
                const box = new THREE.Box3().setFromObject(this.model);
                const center = box.getCenter(new THREE.Vector3());
                const size = box.getSize(new THREE.Vector3());
                
                this.model.position.sub(center);
                
                const maxDimension = Math.max(size.x, size.y, size.z);
                const scale = 3 / maxDimension;
                this.model.scale.setScalar(scale);
                
                const distance = maxDimension * 2;
                this.camera.position.set(distance, distance * 0.5, distance);
                this.controls.target.set(0, 0, 0);
                this.controls.update();
            }

            // Handle model error
            onModelError(error) {
                console.error('Error loading model:', error);
                this.hideLoading();
                this.showError('File model tidak dapat dimuat. Pastikan file model ada dan dapat diakses.');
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

            // Show controls info
            showControlsInfo() {
                if (this.controlsInfo) {
                    setTimeout(() => {
                        this.controlsInfo.style.display = 'block';
                        setTimeout(() => {
                            this.controlsInfo.style.display = 'none';
                        }, 5000);
                    }, 1000);
                }
            }

            // Setup event listeners
            setupEventListeners() {
                window.addEventListener('resize', () => {
                    this.handleResize();
                });
            }

            // Handle window resize
            handleResize() {
                const width = this.container.clientWidth;
                const height = this.container.clientHeight;
                
                this.camera.aspect = width / height;
                this.camera.updateProjectionMatrix();
                
                this.renderer.setSize(width, height);
                this.renderer.setPixelRatio(window.devicePixelRatio);
            }

            // Animation loop
            animate() {
                this.animationId = requestAnimationFrame(() => {
                    this.animate();
                });

                if (this.controls) {
                    this.controls.update();
                }

                if (this.renderer && this.scene && this.camera) {
                    this.renderer.render(this.scene, this.camera);
                }
            }
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof THREE === 'undefined') {
                console.error('Three.js tidak dimuat');
                document.getElementById('error-message').style.display = 'block';
                return;
            }
            
            if (typeof THREE.GLTFLoader === 'undefined') {
                console.error('GLTFLoader tidak dimuat');
                document.getElementById('error-message').style.display = 'block';
                return;
            }
            
            if (typeof THREE.OrbitControls === 'undefined') {
                console.error('OrbitControls tidak dimuat');
                document.getElementById('error-message').style.display = 'block';
                return;
            }
            
            new ThreeViewer();
        });
    </script>
</body>
</html>
