<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D & AR Viewer - Platform Interaktif</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow: auto;
        }
        
        .hero-section {
            position: relative;
            overflow: hidden;
        }
        
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            overflow: hidden;
        }
        
        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .floating-element:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
    </style>
</head>
<body class="scroll-enabled">
    <!-- Hero Section -->
    <section class="hero-section min-h-screen flex items-center justify-center text-white">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        
        <div class="container mx-auto px-4 text-center relative z-10">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-lg">
                🎮 3D & AR Viewer
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-3xl mx-auto">
                Platform interaktif untuk menjelajahi model 3D dengan teknologi Augmented Reality terdepan
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="/gallery" class="btn-primary px-8 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center gap-2">
                    <span>🎨</span>
                    Jelajahi Gallery
                </a>
                <a href="/viewer" class="btn-primary px-8 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center gap-2">
                    <span>👁️</span>
                    Model Viewer
                </a>
                <a href="/three-viewer" class="btn-primary px-8 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center gap-2">
                    <span>🔧</span>
                    Three.js Viewer
                </a>
            </div>
            
            <!-- Features Grid -->
            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <div class="card p-6 rounded-2xl text-center">
                    <span class="feature-icon">📱</span>
                    <h3 class="text-xl font-semibold mb-3">AR Ready</h3>
                    <p class="opacity-90">Dukungan AR untuk mobile dengan WebXR, Scene Viewer, dan Quick Look</p>
                </div>
                
                <div class="card p-6 rounded-2xl text-center">
                    <span class="feature-icon">🎯</span>
                    <h3 class="text-xl font-semibold mb-3">Interactive 3D</h3>
                    <p class="opacity-90">Kontrol penuh untuk rotasi, zoom, dan pan dengan performa optimal</p>
                </div>
                
                <div class="card p-6 rounded-2xl text-center">
                    <span class="feature-icon">⚡</span>
                    <h3 class="text-xl font-semibold mb-3">Laravel Powered</h3>
                    <p class="opacity-90">Dibangun dengan Laravel untuk performa dan keamanan terbaik</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-white bg-opacity-10 backdrop-blur-sm">
        <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 text-center text-white">
            <div>
                <div class="text-4xl font-bold mb-2">5</div>
                <div class="opacity-90">Model 3D</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">2</div>
                <div class="opacity-90">Kategori</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">100%</div>
                <div class="opacity-90">AR Support</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">∞</div>
                <div class="opacity-90">Browser Support</div>
            </div>
        </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 text-white text-center opacity-75">
        <div class="container mx-auto px-4">
            <p>&copy; 2024 3D & AR Viewer. Dibuat dengan ❤️ untuk pengalaman AR terbaik.</p>
        </div>
    </footer>
</body>
</html>
