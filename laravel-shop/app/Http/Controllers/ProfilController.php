<?php

namespace App\Http\Controllers;

use App\Models\Adresse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('adresses');
        return view('profil.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'telephone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('nom', 'prenom', 'telephone'));
        return back()->with('success', 'Profil mis à jour.');
    }

    public function changerMotDePasse(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        auth()->user()->update(['password' => $request->password]);
        return back()->with('success', 'Mot de passe mis à jour.');
    }

    public function ajouterAdresse(Request $request)
    {
        $request->validate([
            'pays'         => 'required|string|max:100',
            'ville'        => 'required|string|max:100',
            'adresse_ligne' => 'nullable|string|max:255',
            'code_postal'  => 'nullable|string|max:20',
        ]);

        if ($request->par_defaut) {
            auth()->user()->adresses()->update(['par_defaut' => false]);
        }

        Adresse::create([
            ...$request->only('pays', 'ville', 'adresse_ligne', 'code_postal'),
            'user_id'    => auth()->id(),
            'par_defaut' => $request->boolean('par_defaut'),
        ]);

        return back()->with('success', 'Adresse ajoutée.');
    }

    public function supprimerAdresse(Adresse $adresse)
    {
        abort_if($adresse->user_id !== auth()->id(), 403);
        $adresse->delete();
        return back()->with('success', 'Adresse supprimée.');
    }
}
