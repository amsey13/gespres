<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    // 🟢 FORMULAIRE AJOUT
    public function create()
    {
        return view('users.create');
    }

    // 🟢 ENREGISTREMENT
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:4',
            'role'     => 'required',
            'statut'   => 'required'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'statut'   => $request->statut,
            'is_blocked' => false
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur ajouté avec succès');
    }

    // 🟢 FORMULAIRE MODIFICATION
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // 🟢 MISE À JOUR
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'role'   => 'required',
            'statut' => 'required'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->statut = $request->statut;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur modifié');
    }

    // 🟢 SUPPRESSION
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé');
    }

    // 🟡 BLOQUER
    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = true;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur bloqué');
    }

    // 🟢 DÉBLOQUER
    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = false;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilisateur débloqué');
    }
}

