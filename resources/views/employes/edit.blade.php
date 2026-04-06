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
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('employes.update', $employe->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Matricule :</label>
                        <input type="text" class="form-control" value="{{ $employe->matricule }}" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nom complet :</label>
                        <input type="text" name="nom_complet" class="form-control" value="{{ $employe->nom_complet }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Téléphone :</label>
                        <input type="text" name="telephone" class="form-control" value="{{ $employe->telephone }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email :</label>
                        <input type="text" name="email" class="form-control" value="{{ $employe->email }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Fonction :</label>
                        <input type="text" name="fonction" class="form-control" value="{{ $employe->fonction }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Direction :</label>
                        <input type="text" name="direction" class="form-control" value="{{ $employe->direction }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nouvelle photo :</label>
                        <input type="file" name="photo" class="form-control" id="photoInput">
                    </div>

                    <div class="col-md-6 mb-3">
                        <img id="previewImage"
                            src="{{ $employe->photo ? asset('images/employes/'.$employe->photo) : '#' }}"
                            width="120"
                            class="rounded {{ $employe->photo ? '' : 'd-none' }}">
                    </div>

                </div>

                <button class="btn btn-primary">Modifier</button>
                <a href="{{ route('employes.index') }}" class="btn btn-secondary">Retour</a>

            </form>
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
