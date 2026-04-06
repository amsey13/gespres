<?php

namespace App\Exports;

use App\Models\Presence;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PresencesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Presence::all()->map(function($presence){
            return [
                'Employé' => $presence->employe->nom_complet ?? 'N/A',
                'Département' => $presence->departement,
                'Date' => $presence->jour,
                'Heure Arrivée' => $presence->heure_arrive,
                'Heure Départ' => $presence->heure_depart,
                'Statut' => $presence->statut,
            ];
        });
    }

    public function headings(): array
    {
        return ['Employé', 'Département', 'Date', 'Heure Arrivée', 'Heure Départ', 'Statut'];
    }
}
