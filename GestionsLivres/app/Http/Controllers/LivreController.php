<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LivreController extends Controller
{
    // ✅ Liste tous les livres
    public function index()
    {
        $livres = Livre::paginate(3); // 10 livres par page
        return view('livres.index', compact('livres'));
    }

    // ✅ Formulaire de création
    public function create()
    {
        return view('livres.create');
    }

    // ✅ Enregistrement d’un nouveau livre
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_first_name' => 'required|string|max:255',
            'author_last_name' => 'required|string|max:255',
            'author_email' => 'required|email|unique:livres,author_email',
            'author_phone' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'publication_date' => 'required|date',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Livre::create($validated);

        return redirect()->route('livres.index')->with('success', 'Livre ajouté avec succès.') ->with('success', 'Livre ajouté avec succès.');;
    }

    // ✅ Affichage des détails (optionnel)
    public function show(Livre $livre)
    {
        return view('livres.show', compact('livre'));
    }

    // ✅ Formulaire de modification
    public function edit(Livre $livre)
    {
        return view('livres.edit', compact('livre'));
    }

    // ✅ Mise à jour d’un livre
    public function update(Request $request, Livre $livre)
    {
        $validated = $request->validate([
            'author_first_name' => 'required|string|max:255',
            'author_last_name' => 'required|string|max:255',
            'author_email' => 'required|email|unique:livres,author_email,' . $livre->id,
            'author_phone' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'publication_date' => 'required|date',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($livre->cover_image) {
                Storage::disk('public')->delete($livre->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $livre->update($validated);

        return redirect()->route('livres.index')->with('success', 'Livre modifié avec succès.');
    }

    // ✅ Suppression d’un livre
    public function destroy(Livre $livre)
    {
        if ($livre->cover_image) {
            Storage::disk('public')->delete($livre->cover_image);
        }

        $livre->delete();

        return redirect()->route('livres.index')->with('success', 'Livre supprimé avec succès.') ->with('success', 'Livre supprimé avec succès.');;
    }
}
