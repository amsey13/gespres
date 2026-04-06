@extends('layouts.mainadmin')

@section('contenu')
<div class="container">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('services.search') }}" method="GET" class="d-flex mb-3">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nom du service</label>
                        <input type="text" name="nom" class="form-control"
                            placeholder="Rechercher par nom"
                            value="{{ $query ?? '' }}">
                    </div>
                </div>
                <div class="col-md-3 mt-4">
                    <input type="submit" value="Rechercher" class="form-control btn btn-info">
                </div>
                <div class="col-md-1 mt-4">
                    <a href="{{ route('services.index') }}" class="form-control btn btn-info mb-3"><i class="fa fa-undo"></i></a>
                </div>
                <div class="col-md-2 mt-4">
                    <a href="{{ route('services.create') }}" class="form-control btn btn-info mb-3"><i class="fa fa-plus"></i></a>
                </div>
                <div class="col-md-2 mt-4">
                   <a href="{{ route('services.print.pdf') }}" class="btn btn-danger ms-3" ><i class="fa fa-print"></i></a> 
                </div>
            </form>    
        </div>
    </div>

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
@endsection
