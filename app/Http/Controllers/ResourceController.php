<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Category;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    // Liste des ressources disponibles pour les utilisateurs
    public function index()
    {
        $resources = Resource::with('category')->where('status', 'available')->get();
        $categories = Category::all();
        return view('resources.index', compact('resources', 'categories'));
    }

    // Détails d'un serveur ou matériel spécifique
    public function show(Resource $resource)
    {
        return view('resources.show', compact('resource'));
    }
}