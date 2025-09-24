@extends('layouts.app')

@section('title', '3D & AR Gallery - Koleksi Model 3D')

@section('content')
<div class="gallery-page scroll-container">
<style>
    /* Reset untuk halaman gallery */
    body {
        overflow: auto !important;
        height: auto !important;
    }
    
    html {
        overflow: auto !important;
        height: auto !important;
    }
    
    /* Custom styles untuk galeri */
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
    
    .model-preview::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
        animation: shine 2s infinite;
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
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
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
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
        width: 60px;
        height: 60px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    
    .floating-element:nth-child(2) {
        width: 40px;
        height: 40px;
        top: 60%;
        right: 15%;
        animation-delay: 2s;
    }
    
    .floating-element:nth-child(3) {
        width: 80px;
        height: 80px;
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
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

<!-- Hero Section -->
<section class="hero-section">
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    
    <div class="hero-content">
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
            @foreach($categories as $category)
                <button class="filter-btn" data-filter="{{ $category['id'] }}">{{ $category['name'] }}</button>
            @endforeach
        </div>
        
        <!-- Stats -->
        <div class="stats">
            <div class="stat-item">
                <span class="stat-number" id="total-models">{{ $stats['total_models'] }}</span>
                <span class="stat-label">Model 3D</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="ar-enabled">{{ $stats['ar_enabled'] }}</span>
                <span class="stat-label">AR Ready</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="categories">{{ $stats['categories'] }}</span>
                <span class="stat-label">Kategori</span>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-8">
    <div class="container mx-auto px-4">
        <div class="gallery-grid" id="gallery-grid">
            @foreach($models as $model)
                <div class="model-card" data-model-id="{{ $model['id'] }}">
                    <div class="model-preview">
                        <div class="model-icon">{{ $model['preview_icon'] }}</div>
                        @if($model['ar_enabled'])
                            <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>
                        @endif
                    </div>
                    
                    <div class="model-info">
                        <h3 class="model-title">{{ $model['title'] }}</h3>
                        <p class="model-description">{{ $model['description'] }}</p>
                        
                        <div class="model-tags">
                            @foreach($model['tags'] as $tag)
                                <span class="tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        
                        <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                            <span>📦 {{ $model['file_size'] }}</span>
                            <span>🔺 {{ $model['polygons'] }}</span>
                            <span>🎨 {{ $model['textures'] }}</span>
                        </div>
                        
                        <a href="{{ route('viewer.show', $model['id']) }}" class="view-button">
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
            @endforeach
        </div>
        
        <!-- Empty State -->
        <div id="empty-state" class="text-center py-16 hidden">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">Tidak ada model ditemukan</h3>
            <p class="text-gray-500">Coba gunakan kata kunci yang berbeda atau pilih kategori lain</p>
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
            <a href="{{ route('viewer') }}" class="text-blue-400 hover:text-blue-300 transition-colors">Model Viewer</a>
            <a href="{{ route('three.viewer') }}" class="text-blue-400 hover:text-blue-300 transition-colors">Three.js Viewer</a>
            <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300 transition-colors">Home</a>
        </div>
        
        <div class="text-sm text-gray-400">
            © {{ date('Y') }} 3D & AR Gallery. Dibuat dengan ❤️ untuk pengalaman AR terbaik.
        </div>
    </div>
</footer>
</div>
@endsection

@push('scripts')
<script>
// Gallery JavaScript
class GalleryController {
    constructor() {
        this.models = @json($models);
        this.filteredModels = [...this.models];
        this.currentFilter = 'all';
        this.searchQuery = '';
        
        this.galleryGrid = document.getElementById('gallery-grid');
        this.searchInput = document.getElementById('search-input');
        this.filterButtons = document.querySelectorAll('.filter-btn');
        this.emptyState = document.getElementById('empty-state');
        
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Search input
        this.searchInput.addEventListener('input', (e) => {
            this.searchQuery = e.target.value.toLowerCase();
            this.filterModels();
        });

        // Filter buttons
        this.filterButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.setActiveFilter(e.target);
                this.currentFilter = e.target.dataset.filter;
                this.filterModels();
            });
        });
    }

    setActiveFilter(activeButton) {
        this.filterButtons.forEach(btn => btn.classList.remove('active'));
        activeButton.classList.add('active');
    }

    filterModels() {
        this.filteredModels = this.models.filter(model => {
            const matchesCategory = this.currentFilter === 'all' || model.category === this.currentFilter;
            const matchesSearch = this.searchQuery === '' || 
                model.title.toLowerCase().includes(this.searchQuery) ||
                model.description.toLowerCase().includes(this.searchQuery) ||
                model.tags.some(tag => tag.toLowerCase().includes(this.searchQuery));
            
            return matchesCategory && matchesSearch;
        });
        
        this.renderGallery();
    }

    renderGallery() {
        if (this.filteredModels.length === 0) {
            this.showEmptyState();
            return;
        }

        this.hideEmptyState();
        
        this.galleryGrid.innerHTML = this.filteredModels.map(model => `
            <div class="model-card" data-model-id="${model.id}">
                <div class="model-preview">
                    <div class="model-icon">${model.preview_icon}</div>
                    ${model.ar_enabled ? '<div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">AR Ready</div>' : ''}
                </div>
                
                <div class="model-info">
                    <h3 class="model-title">${model.title}</h3>
                    <p class="model-description">${model.description}</p>
                    
                    <div class="model-tags">
                        ${model.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                    </div>
                    
                    <div class="flex justify-between items-center text-xs opacity-75 mb-3">
                        <span>📦 ${model.file_size}</span>
                        <span>🔺 ${model.polygons}</span>
                        <span>🎨 ${model.textures}</span>
                    </div>
                    
                    <a href="/viewer/${model.id}" class="view-button">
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
        `).join('');
    }

    showEmptyState() {
        this.galleryGrid.style.display = 'none';
        this.emptyState.classList.remove('hidden');
    }

    hideEmptyState() {
        this.galleryGrid.style.display = 'grid';
        this.emptyState.classList.add('hidden');
    }
}

// Initialize gallery when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new GalleryController();
});
</script>
@endpush
