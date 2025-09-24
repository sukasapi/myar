<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Get all models data
     */
    private function getModelsData()
    {
        return [
            [
                'id' => 1,
                'title' => 'Fashion Beth 3D Render',
                'description' => 'Model fashion dengan desain modern dan detail yang menakjubkan',
                'category' => 'fashion',
                'tags' => ['fashion', 'clothing', 'modern', 'render'],
                'model_path' => 'assets/fashion_bethm_3drender.glb',
                'preview_icon' => '👗',
                'ar_enabled' => true,
                'file_size' => '2.8 MB',
                'polygons' => '18K',
                'textures' => '5'
            ],
            [
                'id' => 2,
                'title' => 'Fashion Model Premium',
                'description' => 'Model fashion premium dengan kualitas tinggi dan detail yang realistis',
                'category' => 'fashion',
                'tags' => ['fashion', 'premium', 'model', 'high-quality'],
                'model_path' => 'assets/fashion_model (1).glb',
                'preview_icon' => '👘',
                'ar_enabled' => true,
                'file_size' => '3.2 MB',
                'polygons' => '22K',
                'textures' => '6'
            ],
            [
                'id' => 3,
                'title' => 'Fashion Model Classic',
                'description' => 'Model fashion klasik dengan desain timeless dan elegan',
                'category' => 'fashion',
                'tags' => ['fashion', 'classic', 'elegant', 'timeless'],
                'model_path' => 'assets/fashion_model.glb',
                'preview_icon' => '👔',
                'ar_enabled' => true,
                'file_size' => '2.9 MB',
                'polygons' => '20K',
                'textures' => '5'
            ],
            [
                'id' => 4,
                'title' => 'Fashion Outfit Collection',
                'description' => 'Koleksi outfit fashion dengan berbagai variasi dan style',
                'category' => 'fashion',
                'tags' => ['fashion', 'outfit', 'collection', 'style'],
                'model_path' => 'assets/fashion_outfit.glb',
                'preview_icon' => '👕',
                'ar_enabled' => true,
                'file_size' => '3.5 MB',
                'polygons' => '25K',
                'textures' => '7'
            ],
            [
                'id' => 5,
                'title' => '3D Model General',
                'description' => 'Model 3D umum dengan desain yang fleksibel dan dapat disesuaikan',
                'category' => 'art',
                'tags' => ['3d', 'general', 'flexible', 'customizable'],
                'model_path' => 'assets/glb.glb',
                'preview_icon' => '🎨',
                'ar_enabled' => true,
                'file_size' => '2.1 MB',
                'polygons' => '15K',
                'textures' => '4'
            ]
        ];
    }

    /**
     * Get categories data
     */
    private function getCategoriesData()
    {
        return [
            [
                'id' => 'fashion',
                'name' => 'Fashion',
                'icon' => '👗',
                'description' => 'Model fashion dan pakaian dengan desain modern'
            ],
            [
                'id' => 'art',
                'name' => 'Seni & 3D',
                'icon' => '🎨',
                'description' => 'Karya seni dan model 3D umum'
            ]
        ];
    }

    /**
     * Display the gallery page
     */
    public function index()
    {
        $models = $this->getModelsData();
        $categories = $this->getCategoriesData();
        
        $stats = [
            'total_models' => count($models),
            'ar_enabled' => count(array_filter($models, fn($model) => $model['ar_enabled'])),
            'categories' => count($categories)
        ];

        return view('gallery-simple', compact('models', 'categories', 'stats'));
    }

    /**
     * Search models
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $models = $this->getModelsData();
        
        if (!empty($query)) {
            $models = array_filter($models, function($model) use ($query) {
                return stripos($model['title'], $query) !== false ||
                       stripos($model['description'], $query) !== false ||
                       in_array(strtolower($query), array_map('strtolower', $model['tags']));
            });
        }

        return response()->json($models);
    }

    /**
     * Filter models by category
     */
    public function filter($category)
    {
        $models = $this->getModelsData();
        
        if ($category !== 'all') {
            $models = array_filter($models, fn($model) => $model['category'] === $category);
        }

        return response()->json($models);
    }

    /**
     * Get all models (API)
     */
    public function getModels()
    {
        return response()->json($this->getModelsData());
    }

    /**
     * Get specific model (API)
     */
    public function getModel($id)
    {
        $models = $this->getModelsData();
        $model = collect($models)->firstWhere('id', $id);
        
        if (!$model) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        return response()->json($model);
    }
}
