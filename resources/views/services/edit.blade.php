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
        <div class="col-md-8 m-auto">
            <div class="card">
                <div class="card-header" style="background: yellow">
                    <h3 class="text-center text-dark">MODIFICATION D'UN SERVICE</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('services.update', $service->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ $service->nom }}">
                        </div>

                        <div class="mb-3">
                            <label>Direction</label>
                            <select type="text" name="direction" class="form-control">
                                <option value="{{ $service->direction }}">{{ $service->direction }}</option>
                                @foreach ($directions as $direction)
                                    <option value="{{ $direction->nom }}">{{ $direction->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>État</label>
                            <select name="etat" class="form-control">
                                <option value="{{ $service->etat }}">{{ $service->etat }}</option>
                                <option value="Actif">Actif</option>
                                <option value="Inactif">Inactif</option>
                                <option value="En attente">En attente</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div> 
    </div>

</div>
@endsection
