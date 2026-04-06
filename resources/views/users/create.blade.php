@extends('layouts.mainadmin')

@section('contenu')

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 m-auto">
            <div class="card">
                <div class="card-header" style="background: yellow">
                    <h3 align="center">AJOUTER UN NOUVEL UTILISATEUR</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nom complet</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Rôle</label>
                            <select name="role" class="form-control" required>
                                <option value="">Sélectionner</option>
                                <option value="Admin">Admin</option>
                                <option value="Manager">Manager</option>
                                <option value="Utilisateur">Utilisateur</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Statut</label>
                            <select name="statut" class="form-control" required>
                                <option value="Actif">Actif</option>
                                <option value="Inactif">Inactif</option>
                            </select>
                        </div>
                        <button class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
