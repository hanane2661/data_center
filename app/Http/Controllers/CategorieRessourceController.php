<?php

namespace App\Http\Controllers;

use App\Models\CategorieRessource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CategorieRessourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = CategorieRessource::with('user')
                        ->latest()
                        ->paginate(10);

        return view('categorie_ressources.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorie_ressources.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:categorie_ressources,nom',
            'description' => 'nullable|string',
            'img' => 'nullable|image|max:2048', // صورة حتى 2MB
        ]);

        $imgPath = $request->file('img') ? $request->file('img')->store('categorie_images', 'public') : null;

        $categorie = CategorieRessource::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'img' => $imgPath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('categorie_ressources.index')
                         ->with('success', 'Catégorie créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categorie = CategorieRessource::with('ressources')->findOrFail($id);

        return view('categorie_ressources.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categorie = CategorieRessource::findOrFail($id);

        return view('categorie_ressources.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categorie = CategorieRessource::findOrFail($id);

        $request->validate([
            'nom' => "required|string|max:255|unique:categorie_ressources,nom,{$categorie->id_categorie},id_categorie",
            'description' => 'nullable|string',
            'img' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('img')) {
            if ($categorie->img) {
                Storage::disk('public')->delete($categorie->img);
            }
            $imgPath = $request->file('img')->store('categorie_images', 'public');
            $categorie->img = $imgPath;
        }

        $categorie->nom = $request->nom;
        $categorie->description = $request->description;
        $categorie->save();

        return redirect()->route('categorie_ressources.index')
                         ->with('success', 'Catégorie mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categorie = CategorieRessource::findOrFail($id);

        if ($categorie->img) {
            Storage::disk('public')->delete($categorie->img);
        }

        $categorie->delete();

        return redirect()->route('categorie_ressources.index')
                         ->with('success', 'Catégorie supprimée avec succès !');
    }
}
