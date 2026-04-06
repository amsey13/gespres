@extends('layouts.mainadmin')

@section('contenu')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <form action="" method="GET" class="row mb-4">

                <div class="col-md-4">
                    <label>Nom complet</label>
                    <input type="text" name="nom_complet" class="form-control" 
                        value="{{ request('nom_complet') }}" placeholder="Rechercher nom complet">
                </div>

                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" name="telephone" class="form-control" 
                        value="{{ request('telephone') }}" placeholder="Rechercher telephone">
                </div>
                <div class="col-md-3 mt-4">
                    <a  href="{{ route('presences.print.pdf', request()->all()) }}" class="btn btn-danger form-control">
                        <i class="fa fa-print"></i> Rapport
                    </a>
                </div>
                
            </form>

        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('presences.search') }}" method="GET" class="row mb-4">
                <div class="col-md-3">
                    <label>Date (Jour)</label>
                    <input type="date" class="form-control" name="date" value="{{ request('date') }}">
                </div>

                <div class="col-md-3">
                    <label>Mois</label>
                    <input type="month" class="form-control" name="mois" value="{{ request('mois') }}">
                </div>

                <div class="col-md-2">
                    <label>Année</label>
                    <input type="number" class="form-control" name="annee" 
                        min="2000" max="2100" placeholder="2025" value="{{ request('annee') }}">
                </div>

                <div class="col-md-2 mt-4">
                    <button class="btn btn-info form-control">
                        <i class="fa fa-search"></i> Filtrer
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('presences.print.pdf', request()->all()) }}" 
                        class="btn btn-danger form-control mt-4">
                            <i class="fa fa-file-pdf"></i> Rapport
                    </a>
                </div>
            </form>

        </div>
    </div>
    <div class="card shadow">
        <div class="card-body p-0">

            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>N°</th>
                        <th>Employé</th>
                        <th>Direction / Agence</th>
                        <th>Date</th>
                        <th>Heure Arrivée</th>
                        <th>Heure Départ</th>
                        <th>Statut</th>
                        <th>Durée</th>
                    </tr>
                </thead>

                <tbody>
                    @php $i=1; @endphp
                    @forelse($presences as $presence)
                    <tr>
                        <td>{{ $i++ }}</td>

                        <td>
                            {{ $presence->employe->nom_complet }}
                            <br>
                            <small class="text-muted">{{ $presence->employe->telephone }}</small>
                        </td>

                        <td>{{ $presence->departement ?? '—' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($presence->jour)->locale('fr')->translatedFormat('l d/m/Y') }}
                            
                        </td>
                        <td>{{ $presence->heure_arrive ?? '—' }}</td>

                        <td>{{ $presence->heure_depart ?? '—' }}</td>

                        <td>
                            <span class="badge 
                                @if($presence->statut == 'Présent') bg-primary 
                                @elseif($presence->statut == 'Sorti') bg-danger 
                                @else bg-info 
                                @endif
                            ">
                                {{ $presence->statut }}
                            </span>
                        </td>

                        <td>
                            @if($presence->heure_arrive && $presence->heure_depart)
                                {{ \Carbon\Carbon::parse($presence->heure_arrive)
                                    ->diff(\Carbon\Carbon::parse($presence->heure_depart))
                                    ->format('%H:%I:%S') }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-3">Aucune présence trouvée.</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
