<?php

namespace App\Http\Controllers;

use App\Models\AgenceDirection;
use App\Models\Service;
use App\Models\Employe;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AgenceDirectionController extends Controller
{
    // Afficher toutes les agences
    public function index()
    {
        $agences = AgenceDirection::all();
        return view('directions.index', compact('agences'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $agences = AgenceDirection::all();
        return view('directions.create', compact('agences'));
    }

    // Enregistrer une nouvelle agence
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'lieu' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
        ]);

        AgenceDirection::create($request->all());

        return redirect()->back()->with('success', 'Agence créée avec succès !');
    }

    // Afficher le formulaire d'édition
    public function edit($id)
    {
        $agence = AgenceDirection::find($id);
        return view('directions.edit', compact('agence'));
    }

    // Mettre à jour une agence
    public function update(Request $request, $id)
    {
        $agence = AgenceDirection::find($id);
        $request->validate([
            'nom' => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'lieu' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
        ]);

        $agence->update($request->all());

        return redirect()->route('agences.index')->with('success', 'Agence mise à jour avec succès !');
    }

    // Supprimer une agence
    public function destroy($id)
    {
        $agence = AgenceDirection::find($id);
        $agence->delete();
        return redirect()->route('agences.index')->with('success', 'Agence supprimée avec succès !');
    }

    public function search(Request $request)
    {
        $query = $request->input('nom');

        $agences = AgenceDirection::where('nom', 'LIKE', "%{$query}%")->get();

        return view('directions.index', compact('agences', 'query'));
    }

    public function printPdf()
    {
        // Recherche si un filtre est appliqué
        

        $agences = AgenceDirection::all();

        // Génération du PDF
        $pdf = Pdf::loadView('directions.pdf',compact('agences'));

        // Configuration du format
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Liste_des_directions.pdf');
    }

    public function showDirection($direction)
    {
        // Récupérer les services de la direction
        $services = Service::where('direction', $direction)->get();

        // Récupérer les employés de la direction
        $employes = Employe::where('direction', $direction)->get();

        // Envoyer à la vue
        return view('directions.details', compact('direction', 'services', 'employes'));
    }

}
