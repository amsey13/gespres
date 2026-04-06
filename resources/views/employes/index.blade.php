@extends('layouts.mainadmin')
@section('contenu')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('employes.search') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="nom_complet" class="form-control" placeholder="Nom complet">
                </div>
                <div class="col-md-2">
                    <input type="text" name="telephone" class="form-control" placeholder="Téléphone">
                </div>
                <div class="col-md-3">
                    <input type="text" name="email" class="form-control" placeholder="Email">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-info w-100"><i class="fa fa-search"></i></button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('employes.index') }}" class="btn btn-info form-control btn-sm"><i class="fa fa-undo"></i></a>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('employes.create') }}" class="btn btn-info form-control btn-sm"><i class="fa fa-plus"></i></a>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('employes.imprimer') }}" class="btn btn-danger mb-3">
                        <i class="fas fa-file-pdf"></i> 
                    </a>
                </div>
                
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($employes as $emp)
            <div class="col-md-4 mb-4 shadow">
                <div class="card shadow-sm border-0">

                    <div class="card-body text-center">

                        {{-- PHOTO --}}
                        @if($emp->photo)
                            <img src="{{ asset('images/employes/'.$emp->photo) }}"
                                 class="rounded-circle mb-3"
                                 width="100" height="100"
                                 style="object-fit: cover">
                        @else
                            <img src="{{ asset('assets/img/user.jpg') }}"
                                 class="rounded-circle mb-3"
                                 width="100" height="100">
                        @endif

                        <h5 class="card-title">{{ $emp->nom_complet }}</h5>
                        <p class="text-muted mb-1"><strong>Matricule :</strong> {{ $emp->matricule }}</p>
                        <p class="text-muted mb-1"><strong>Fonction :</strong> {{ $emp->fonction }}</p>
                        <p class="text-muted mb-1"><strong>Direction :</strong> {{ $emp->direction }}</p>

                        <p class="mt-2 mb-1">
                            <i class="bi bi-telephone"></i> {{ $emp->telephone ?? '---' }}
                        </p>

                        <p class="mb-3">
                            <i class="bi bi-envelope"></i> {{ $emp->email ?? '---' }}
                        </p>

                        <div class="d-flex justify-content-center gap-2">

                            <a href="{{ route('employes.edit', $emp->id) }}"
                               class="btn btn-warning btn-sm rounded-circle">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="{{ route('employes.destroy', $emp->id) }}"
                                  method="POST" class="delete-form d-inline">
                                @csrf
                                <button class="btn btn-danger btn-sm rounded-circle"><i class="fa fa-trash"></i></button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12 text-center text-muted">
                Aucun employé trouvé.
            </div>
        @endforelse
    </div>

</div>

<script>
    document.querySelectorAll(".delete-form").forEach(form => {
        form.addEventListener("submit", function(e){
            if(!confirm("Voulez-vous vraiment supprimer cet employé ?")) {
                e.preventDefault();
            }
        });
    });
</script>

@endsection
