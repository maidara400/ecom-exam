<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('commandes')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create() { return view('admin.users.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|unique:users',
            'telephone' => 'nullable|string|max:20',
            'role'      => 'required|in:admin,client',
            'password'  => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé.');
    }

    public function show(User $user)
    {
        $user->load(['commandes.lignes', 'adresses']);
        return view('admin.users.show', compact('user'));
    }

    public function toggleActif(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Impossible de désactiver votre propre compte.');
        }
        $user->update(['actif' => !$user->actif]);
        return back()->with('success', 'Statut utilisateur modifié.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Impossible de supprimer votre propre compte.');
        }
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }
}
