@extends('layouts.mainadmin')

@section('contenu')

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 m-auto">
            <div class="card">
                <div class="card-header" style="background: yellow">
                    <h3 align="center">Modification des informations</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nom complet</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Nouveau mot de passe (optionnel)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Rôle</label>
                            <select name="role" class="form-control" required>
                                <option {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                                <option {{ $user->role == 'Manager' ? 'selected' : '' }}>Manager</option>
                                <option {{ $user->role == 'Utilisateur' ? 'selected' : '' }}>Utilisateur</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Statut</label>
                            <select name="statut" class="form-control" required>
                                <option {{ $user->statut == 'Actif' ? 'selected' : '' }}>Actif</option>
                                <option {{ $user->statut == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>

                        <button class="btn btn-success">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
