@extends('layouts.mainadmin')

@section('contenu')

<div class="container mt-4">

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Ajouter un utilisateur</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr class="bg-dark">
                <th class="text-white">#</th>
                <th class="text-white">Nom</th>
                <th class="text-white">Email</th>
                <th class="text-white">Rôle</th>
                <th class="text-white">Statut</th>
                <th class="text-white">Bloqué ?</th>
                <th class="text-white">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $key => $u)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role }}</td>
                <td>{{ $u->statut }}</td>
                <td>
                    @if($u->is_blocked)
                        <span class="badge bg-danger">Oui</span>
                    @else
                        <span class="badge bg-success">Non</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>

                    <a href="{{ route('users.delete', $u->id) }}" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer cet utilisateur ?')">
                        <i class="fa fa-trash"></i>
                    </a>

                    @if(!$u->is_blocked)
                        <a href="{{ route('users.block', $u->id) }}" class="btn btn-sm btn-dark"><i class="fa fa-lock"></i></a>
                    @else
                        <a href="{{ route('users.unblock', $u->id) }}" class="btn btn-sm btn-success"><i class="fa fa-unlock"></i></a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
