<?php

namespace App\Http\Controllers;

use App\Models\Ressource;
use App\Models\CategorieRessource;
use Illuminate\Http\Request;

class RessourceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    //lister toutes les ressources
    public function index()
    {
        $ressources = Ressource::with('categorie')
            ->latest('date_creation')
            ->paginate(10);

        return view('ressources.index', compact('ressources'));
    }

   //create a new resource
    public function create()
    {
        $categories = CategorieRessource::all();
        return view('ressources.create', compact('categories'));
    }

    // store a new resource
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'img' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'cpu' => 'required|string|max:50',
            'ram' => 'required|string|max:50',
            'capacite_stockage' => 'required|string|max:50',
            'bande_passante' => 'required|string|max:50',
            'os' => 'required|string|max:100',
            'localisation' => 'required|string|max:255',
            'statut' => 'required|string|in:disponible,occupé,maintenance',
            'id_categorie' => 'required|exists:categorie_ressources,id_categorie',
        ]);


        if($request->hasFile('img')){
            $path = $request->file('img')->store('ressources', 'public');
            $validated['img'] = $path;
        }

        Ressource::create($validated);

        return redirect()->route('ressources.index')->with('success', 'Ressource ajoutée avec succès !');
    }

    //afficher une ressource spécifique
    public function show($id)
    {
        $ressource = Ressource::with('categorie', 'reservations')->findOrFail($id);
        return view('ressources.show', compact('ressource'));
    }

    //editer une ressource
    public function edit($id)
    {
        $ressource = Ressource::findOrFail($id);
        $categories = CategorieRessource::all();
        return view('ressources.edit', compact('ressource', 'categories'));
    }

    //mettre à jour une ressource
    public function update(Request $request, $id)
    {
        $ressource = Ressource::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'img' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'cpu' => 'required|string|max:50',
            'ram' => 'required|string|max:50',
            'capacite_stockage' => 'required|string|max:50',
            'bande_passante' => 'required|string|max:50',
            'os' => 'required|string|max:100',
            'localisation' => 'required|string|max:255',
            'statut' => 'required|string|in:disponible,occupé,maintenance',
            'id_categorie' => 'required|exists:categorie_ressources,id_categorie',
        ]);

        // test upload image
        if($request->hasFile('img')){
            $path = $request->file('img')->store('ressources', 'public');
            $validated['img'] = $path;
        }

        $ressource->update($validated);

        return redirect()->route('ressources.index')->with('success', 'Ressource modifiée avec succès !');
    }

    //delete a resource
    public function destroy($id)
    {
        $ressource = Ressource::findOrFail($id);
        $ressource->delete();

        return redirect()->route('ressources.index')->with('success', 'Ressource supprimée avec succès !');
    }
}
