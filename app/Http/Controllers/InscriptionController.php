<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InscriptionController extends Controller
{
    // Affiche le tableau pour l'admin
    public function index() {
        $inscrits = Inscription::all();
        return view('inscrits', ['inscrits' => $inscrits]);
    }

    // Affiche le formulaire
    public function create() {
        return view('inscription');
    }

    // Enregistre les données
    public function store(Request $request) {
        try {
            $request->validate([
                'nom' => 'required|string|max:255',
                'email' => 'required|email|unique:inscriptions',
                'contact' => 'required|string',
                'password' => 'required|min:6',
            ]);

            Inscription::create([
                'nom' => $request->nom,
                'email' => $request->email,
                'contact' => $request->contact,
                'password' => Hash::make($request->password)
            ]);

            return redirect('/')->with('success', 'Inscription réussie ! Bienvenue.');

        } catch (\Exception $e) {
            return back()->with('error', 'Échec de l\'inscription. Vérifiez vos infos.')->withInput();
        }
    }
    // Affiche le formulaire de modification pré-rempli
public function edit($id) {
    $inscrit = Inscription::findOrFail($id); // Trouve l'inscrit ou erreur 404
    return view('edit', ['inscrit' => $inscrit]);
}

// Traite la modification
public function update(Request $request, $id) {
    $inscrit = Inscription::findOrFail($id);
    
    $request->validate([
        'nom' => 'required|string|max:255',
        'email' => 'required|email|unique:inscriptions,email,'.$id, // Ignore l'email actuel
        'contact' => 'required|string',
    ]);

    $inscrit->update([
        'nom' => $request->nom,
        'email' => $request->email,
        'contact' => $request->contact,
        'password' => $request->password,
        // On ne modifie pas le password ici pour simplifier
    ]);

    return redirect('/inscrits')->with('success', 'Inscrit modifié avec succès !');
}

// Supprime un inscrit
public function destroy($id) {
    $inscrit = Inscription::findOrFail($id);
    $inscrit->delete();
    
    return redirect('/inscrits')->with('success', 'Inscrit supprimé avec succès !');
}
}