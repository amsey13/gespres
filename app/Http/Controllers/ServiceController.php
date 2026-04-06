<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\AgenceDirection;
use Illuminate\Http\Request;
use PDF;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
         $services = Service::all();
         $directions = AgenceDirection::all();
        return view('services.create', compact('services','directions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'direction' => 'required',
            'etat' => 'required',
        ]);

        Service::create($request->all());

        return redirect()->route('services.index')
                         ->with('success', 'Service ajouté avec succès');
    }

    public function edit($id)
    {
        $directions = AgenceDirection::all();
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service','directions'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'direction' => 'required',
            'etat' => 'required',
        ]);

        $service = Service::findOrFail($id);
        $service->update($request->all());

        return redirect()->route('services.index')
                         ->with('success', 'Service modifié avec succès');
    }

    public function destroy($id)
    {
        Service::destroy($id);

        return redirect()->route('services.index')
                         ->with('success', 'Service supprimé avec succès');
    }

    public function search(Request $request)
    {
        $query = $request->input('nom');

        // Rechercher par LIKE
        $services = Service::where('nom', 'LIKE', "%{$query}%")->get();

        return view('services.index', [
            'services' => $services,
            'query' => $query
        ]);
    }

    public function printPdf()
    {
        $services = Service::all();

        // Envoi des données à la vue PDF
        $pdf = PDF::loadView('services.pdf', compact('services'))
                ->setPaper('A4', 'portrait');

        return $pdf->stream('liste_services.pdf');
    }

}

