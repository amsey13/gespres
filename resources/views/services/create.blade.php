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
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label>Nom Service</label>
                                <input type="text" name="nom" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label>Direction</label>
                                <select name="direction" class="form-control">
                                    @foreach ($directions as $direction)
                                        <option value="{{$direction->nom}}">{{$direction->nom}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label>État</label>
                                <select name="etat" class="form-control">
                                    <option value="Actif">Actif</option>
                                    <option value="Inactif">Inactif</option>
                                    <option value="En attente">En attente</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-info form-control">Enregistrer</button>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('services.index') }}" class="btn btn-secondary form-control">Retour</a>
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
                        <tr class="bg-dark text-white">
                            <th>Nom</th>
                            <th>Direction</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>

                        @foreach ($services as $service)
                        <tr>
                            <td>{{ $service->nom }}</td>
                            <td>{{ $service->direction }}</td>
                            <td>{{ $service->etat }}</td>
                            <td>
                                <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('services.destroy', $service->id) }}" 
                                    method="POST" 
                                    style="display:inline;"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">

                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>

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
