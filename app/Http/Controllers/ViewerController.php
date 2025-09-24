<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\GalleryController;

class ViewerController extends Controller
{
    /**
     * Display the model viewer page
     */
    public function index()
    {
        return view('viewer');
    }

    /**
     * Display specific model in viewer
     */
    public function show($modelId)
    {
        $galleryController = new GalleryController();
        $model = $galleryController->getModel($modelId);
        
        if ($model->getStatusCode() === 404) {
            abort(404, 'Model not found');
        }

        $modelData = $model->getData();
        
        return view('viewer', compact('modelData'));
    }

    /**
     * Display the Three.js viewer page
     */
    public function threeViewer()
    {
        return view('three-viewer');
    }

    /**
     * Display specific model in Three.js viewer
     */
    public function threeViewerShow($modelId)
    {
        $galleryController = new GalleryController();
        $model = $galleryController->getModel($modelId);
        
        if ($model->getStatusCode() === 404) {
            abort(404, 'Model not found');
        }

        $modelData = $model->getData();
        
        return view('three-viewer', compact('modelData'));
    }

    /**
     * Display the simple Three.js viewer page
     */
    public function threeViewerSimple()
    {
        return view('three-viewer-simple');
    }
}
