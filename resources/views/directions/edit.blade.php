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
                    <h3 align="center" style="color:black">MODIFICATION D'UNE DIRECTION</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('agences.update', $agence->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ $agence->nom }}">
                        </div>
                        <div class="mb-3">
                            <label>Responsable</label>
                            <input type="text" name="responsable" class="form-control" value="{{ $agence->responsable }}">
                        </div>
                        <div class="mb-3">
                            <label>Lieu</label>
                            <input type="text" name="lieu" class="form-control" value="{{ $agence->lieu }}">
                        </div>
                        <div class="mb-3">
                            <label>Contact</label>
                            <input type="text" name="contact" class="form-control" value="{{ $agence->contact }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div> 
    </div>   
</div>
@endsection
