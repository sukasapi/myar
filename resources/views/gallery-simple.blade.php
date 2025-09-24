<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D & AR Gallery - Koleksi Model 3D</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            overflow: auto;
            height: auto;
            background: #f3f4f6;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }
        
        .model-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .model-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        
        .model-preview {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .model-icon {
            font-size: 4rem;
            color: #4a5568;
            opacity: 0.7;
        }
        
        .model-info {
            padding: 1.5rem;
            color: white;
        }
        
        .model-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .model-description {
            font-size: 0.875rem;
            opacity: 0.9;
            line-height: 1.4;
            margin-bottom: 1rem;
        }
        
        .model-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .tag {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }
        
        .view-button {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .view-button:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .search-bar {
            max-width: 500px;
            margin: 2rem auto;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #4a5568;
        }
        
        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            cursor: pointer;
        }
        
        .filter-btn.active,
        .filter-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }
        
        .stat-label {
            font-size: 0.875rem;
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: 1fr;
                padding: 1rem;
                gap: 1rem;
            }
            
            .hero-section {
                padding: 2rem 1rem;
            }
            
            .filter-buttons {
                gap: 0.5rem;
            }
            
            .stats {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 text-shadow-lg">
                🎮 3D & AR Gallery
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90">
                Jelajahi koleksi model 3D interaktif dengan teknologi AR
            </p>
            
            <!-- Search Bar -->
            <div class="search-bar">
                <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" id="search-input" class="search-input" placeholder="Cari model 3D...">
            </div>
            
            <!-- Filter Buttons -->
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="fashion">Fashion</button>
                <button class="filter-btn" data-filter="art">Seni & 3D</button>
            </div>
            
            <!-- Stats -->
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number" id="total-models">5</span>
                    <span class="stat-label">Model 3D</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" id="ar-enabled">5</span>
                    <span class="stat-label">AR Ready</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" id="categories">2</span>
                    <span class="stat-label">Kategori</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div class="gallery-grid" id="gallery-grid">
                <!-- Model cards -->
                <div class="model-card">
                    <div class="model-preview">
                        <div class="model-icon">👗</div>
                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                    </div>
                    <div class="model-info">
                        <h3 class="model-title">Fashion Beth 3D Render</h3>
                        <p class="model-description">Model fashion dengan desain modern dan detail yang menakjubkan</p>
                        <div class="model-tags">
                            <span class="tag">fashion</span>
                            <span class="tag">clothing</span>
                            <span class="tag">modern</span>
                            <span class="tag">render</span>
                        </div>
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 2.8 MB</span>
                            <span>🔺 18K</span>
                            <span>🎨 5</span>
                        </div>
                        <a href="/viewer/1" class="view-button">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat dalam 3D
                            </span>
                        </a>
                    </div>
                </div>
                
                <div class="model-card">
                    <div class="model-preview">
                        <div class="model-icon">👘</div>
                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                    </div>
                    <div class="model-info">
                        <h3 class="model-title">Fashion Model Premium</h3>
                        <p class="model-description">Model fashion premium dengan kualitas tinggi dan detail yang realistis</p>
                        <div class="model-tags">
                            <span class="tag">fashion</span>
                            <span class="tag">premium</span>
                            <span class="tag">model</span>
                            <span class="tag">high-quality</span>
                        </div>
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 3.2 MB</span>
                            <span>🔺 22K</span>
                            <span>🎨 6</span>
                        </div>
                        <a href="/viewer/2" class="view-button">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat dalam 3D
                            </span>
                        </a>
                    </div>
                </div>
                
                <div class="model-card">
                    <div class="model-preview">
                        <div class="model-icon">👔</div>
                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                    </div>
                    <div class="model-info">
                        <h3 class="model-title">Fashion Model Classic</h3>
                        <p class="model-description">Model fashion klasik dengan desain timeless dan elegan</p>
                        <div class="model-tags">
                            <span class="tag">fashion</span>
                            <span class="tag">classic</span>
                            <span class="tag">elegant</span>
                            <span class="tag">timeless</span>
                        </div>
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 2.9 MB</span>
                            <span>🔺 20K</span>
                            <span>🎨 5</span>
                        </div>
                        <a href="/viewer/3" class="view-button">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat dalam 3D
                            </span>
                        </a>
                    </div>
                </div>
                
                <div class="model-card">
                    <div class="model-preview">
                        <div class="model-icon">👕</div>
                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                    </div>
                    <div class="model-info">
                        <h3 class="model-title">Fashion Outfit Collection</h3>
                        <p class="model-description">Koleksi outfit fashion dengan berbagai variasi dan style</p>
                        <div class="model-tags">
                            <span class="tag">fashion</span>
                            <span class="tag">outfit</span>
                            <span class="tag">collection</span>
                            <span class="tag">style</span>
                        </div>
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 3.5 MB</span>
                            <span>🔺 25K</span>
                            <span>🎨 7</span>
                        </div>
                        <a href="/viewer/4" class="view-button">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat dalam 3D
                            </span>
                        </a>
                    </div>
                </div>
                
                <div class="model-card">
                    <div class="model-preview">
                        <div class="model-icon">🎨</div>
                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                    </div>
                    <div class="model-info">
                        <h3 class="model-title">3D Model General</h3>
                        <p class="model-description">Model 3D umum dengan desain yang fleksibel dan dapat disesuaikan</p>
                        <div class="model-tags">
                            <span class="tag">3d</span>
                            <span class="tag">general</span>
                            <span class="tag">flexible</span>
                            <span class="tag">customizable</span>
                        </div>
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 2.1 MB</span>
                            <span>🔺 15K</span>
                            <span>🎨 4</span>
                        </div>
                        <a href="/viewer/5" class="view-button">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat dalam 3D
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4">
                <h3 class="text-xl font-semibold mb-2">🎮 3D & AR Gallery</h3>
                <p class="text-gray-300">Platform untuk menjelajahi model 3D dengan teknologi AR terdepan</p>
            </div>
            
            <div class="flex justify-center gap-6 mb-4">
                <a href="/viewer" class="text-blue-400 hover:text-blue-300 transition-colors">Model Viewer</a>
                <a href="/three-viewer" class="text-blue-400 hover:text-blue-300 transition-colors">Three.js Viewer</a>
                <a href="/" class="text-blue-400 hover:text-blue-300 transition-colors">Home</a>
            </div>
            
            <div class="text-sm text-gray-400">
                © 2024 3D & AR Gallery. Dibuat dengan ❤️ untuk pengalaman AR terbaik.
            </div>
        </div>
    </footer>
</body>
</html>
