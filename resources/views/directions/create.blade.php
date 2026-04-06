@extends('layouts.mainadmin')

@section('contenu')
<div class="container">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('agences.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label>Nom</label>
                                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}">
                            </div>
                            <div class="col-md-4">
                                <label>Responsable</label>
                                <input type="text" name="responsable" class="form-control" value="{{ old('responsable') }}">
                            </div>
                            <div class="col-md-4">
                                <label>Lieu</label>
                                <input type="text" name="lieu" class="form-control" value="{{ old('lieu') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Contact</label>
                                <input type="text" name="contact" class="form-control" value="{{ old('contact') }}">
                            </div>
                            <div class="col-md-4">
                                <label for=""></label>
                                <button type="submit" class="btn btn-info mt-2 form-control">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <tr style="background: black">
                            <th style="color:white">Nom</th>
                            <th style="color:white">Responsable</th>
                            <th style="color:white">Lieu</th>
                            <th style="color:white">Contact</th>
                            <th style="color:white">Actions</th>
                        </tr>
                        @foreach($agences as $agence)
                        <tr>
                            <td>{{ $agence->nom }}</td>
                            <td>{{ $agence->responsable }}</td>
                            <td>{{ $agence->lieu }}</td>
                            <td>{{ $agence->contact }}</td>
                            <td>
                                <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                                <form action="{{ route('agences.destroy', $agence->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">
                                    @csrf
                                    <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
