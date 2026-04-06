@extends('layouts.mainadmin')

@section('contenu')
<div class="container">

    <h3 class="text-center mb-3">Détails de la direction : <strong>{{ $direction }}</strong></h3>

    {{-- Liste des services --}}
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h4>Services appartenant à cette direction</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <tr class="bg-dark text-white">
                    <th>Nom</th>
                    <th>État</th>
                </tr>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->nom }}</td>
                    <td>{{ $service->etat }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>

    {{-- Liste des employés --}}
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Employés appartenant à cette direction</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <tr class="bg-dark text-white">
                    <th>Matricule</th>
                    <th>Nom complet</th>
                    <th>Téléphone</th>
                    <th>Fonction</th>
                    <th>Status</th>
                </tr>
                @foreach($employes as $emp)
                <tr>
                    <td>{{ $emp->matricule }}</td>
                    <td>{{ $emp->nom_complet }}</td>
                    <td>{{ $emp->telephone }}</td>
                    <td>{{ $emp->fonction }}</td>
                    <td>{{ $emp->status }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>

</div>
@endsection
