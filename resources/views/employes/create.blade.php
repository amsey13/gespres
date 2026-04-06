@extends('layouts.mainadmin')

@section('contenu')

<div class="container mt-4">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header" style="background: yellow">
                    <h4 align="center" style="color: black;font-weight: bold">AJOUT D'UN NOUVEL EMPLOYE</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('employes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Matricule :</label>
                                <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nom complet :</label>
                                <input type="text" name="nom_complet" class="form-control" value="{{ old('nom_complet') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Téléphone :</label>
                                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Email :</label>
                                <input type="text" name="email" class="form-control" value="{{ old('email') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fonction :</label>
                                <input type="text" name="fonction" class="form-control" value="{{ old('fonction') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Agence/Direction :</label>
                                <select name="direction" class="form-control">
                                    @foreach ($directions as $direction)
                                        <option value="{{ $direction->nom }}">{{ $direction->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Photo :</label>
                                <input type="file" name="photo" class="form-control" id="photoInput">
                            </div>
                            <div class="col-md-6 mb-3">
                                <img id="previewImage" src="#" alt="" width="110" class="d-none rounded mt-3">
                            </div>
                        </div>
                        <button class="btn btn-info">Enregistrer</button>
                        <a href="{{ route('employes.index') }}" class="btn btn-secondary">Retour</a>
                    </form>
                </div>
            </div>
        </div>
   </div>
</div>

<script>
document.getElementById('photoInput').addEventListener('change', function(e){
    let preview = document.getElementById('previewImage');
    preview.src = URL.createObjectURL(e.target.files[0]);
    preview.classList.remove('d-none');
});
</script>

@endsection
