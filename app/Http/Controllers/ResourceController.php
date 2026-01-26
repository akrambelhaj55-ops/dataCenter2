<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreResourceRequest;
class ResourceController extends Controller
{
    // Liste des ressources disponibles pour les utilisateurs
    public function index(Request $request)
    {
        // On récupère toutes les ressources (ou filtrées si on garde la logique de recherche ici, mais index() semblait simple précédemment)
        // Note: La logique de filtrage avancée était dans le route closure, mais ici c'est le contrôleur.
        // Si la closure route utilise ce contrôleur, il faut réintégrer la logique ou s'assurer que c'est cohérent.
        // Le code précédent vu dans web.php pour /resources pointait ici.
        // On va garder simple pour l'instant comme c'était, mais en ajoutant pendingResourceIds.

        $resources = Resource::with('category')->get();
        $categories = Category::all();

        // Récupérer les réservations en attente de l'utilisateur pour désactiver le bouton
        $pendingResourceIds = [];
        if (\Illuminate\Support\Facades\Auth::check()) {
            $pendingResourceIds = \App\Models\Reservation::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('status', 'pending')
                ->pluck('resource_id')
                ->toArray();
        }

        return view('resources.index', compact('resources', 'categories', 'pendingResourceIds'));
    }

    // Détails d'un serveur ou matériel spécifique
    public function show(Resource $resource)
    {
        return view('resources.show', compact('resource'));
    }
    public function store(StoreResourceRequest $request)
    {
        Resource::create($request->validated());
        return redirect()->route('resources.index')->with('success', 'Matériel ajouté avec succès !');
    }

    public function create()
    {
        $categories = Category::all();
        return view('resources.create', compact('categories'));
    }

    public function edit(Resource $resource)
    {
        $categories = Category::all();
        return view('resources.edit', compact('resource', 'categories'));
    }

    public function update(Request $request, Resource $resource)
    {
        // Simple validation directly here to avoid creating Request class for now
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255',
            'specifications' => 'nullable|string', // Assuming text/json input
            'status' => 'required|in:available,occupied,maintenance,offline',
        ]);

        $resource->update($validated);
        return redirect()->route('resources.index')->with('success', 'Matériel mis à jour avec succès !');
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('resources.index')->with('success', 'Matériel supprimé avec succès.');
    }
}