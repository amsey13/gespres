@extends('layouts.mainadmin')

@section('contenu')
<div class="container">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('agences.search') }}" method="GET" class="d-flex mb-3">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Nom direction</label>
                        <input type="text" name="nom" class="form-control" placeholder="Rechercher par nom" value="{{ $query ?? '' }}">
                    </div>
                </div>
                <div class="col-md-3 mt-4">
                    <input type="submit" value="Rechercher" class="form-control btn btn-info">
                </div>
                <div class="col-md-1 mt-4">
                    <a href="{{ route('agences.index') }}" class="form-control btn btn-info mb-3"><i class="fa fa-undo"></i></a>
                </div>
                <div class="col-md-2 mt-4">
                    <a href="{{ route('agences.create') }}" class="form-control btn btn-info mb-3"><i class="fa fa-plus"></i></a>
                </div>
                <div class="col-md-2 mt-4">
                   <a href="{{ route('agences.print.pdf') }}" class="btn btn-danger ms-3" ><i class="fa fa-print"></i></a> 
                </div>
            </form>    
        </div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered  table-hover">
        <tr class="bg-dark">
            <th class="text-white">Nom</th>
            <th class="text-white">Responsable</th>
            <th class="text-white">Lieu</th>
            <th class="text-white">Contact</th>
            <th class="text-white">Actions</th>
        </tr>
        @foreach($agences as $agence)
        <tr>
            <td>{{ $agence->nom }}</td>
            <td>{{ $agence->responsable }}</td>
            <td>{{ $agence->lieu }}</td>
            <td>{{ $agence->contact }}</td>
            <td>
                <a href="{{ route('agences.edit', $agence->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                <a href="{{ route('directions.details', $agence->nom) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>
                <form action="{{ route('agences.destroy', $agence->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">
                    @csrf
                    <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
