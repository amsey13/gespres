<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\AgenceDirection;
use Illuminate\Http\Request;
use Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeController extends Controller
{
    // ➤ LISTE DES EMPLOYÉS
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }
    // ➤ FORMULAIRE D'AJOUT
    public function create()
    {
        $directions = AgenceDirection::all();
        return view('employes.create',compact('directions'));
    }
    // ➤ ENREGISTREMENT
    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'matricule' => 'required|min:3|unique:employes,matricule',
            'nom_complet' => 'required|min:3',
            'telephone' => 'nullable|unique:employes,telephone',
            'email' => 'nullable|email|unique:employes,email',
            'fonction' => 'nullable',
            'direction' => 'nullable',
            'photo' => 'nullable|image|max:2048'
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        } else {

            $employe = new Employe();
            $employe->matricule = $request->matricule;
            $employe->nom_complet = $request->nom_complet;
            $employe->telephone = $request->telephone;
            $employe->email = $request->email;
            $employe->fonction = $request->fonction;
            $employe->direction = $request->direction;

            // Traitement de l'image : même méthode que ton code
            if ($request->file('photo')) {
                $file = $request->file('photo');
                $uploadDestination = "images/employes";
                $originalExtensions = $file->getClientOriginalExtension();
                $originalName = time() . "." . $originalExtensions;

                // Upload du fichier
                $file->move($uploadDestination, $originalName);

                $employe->photo = $originalName;
            }

            $employe->save();

            return redirect()->route('employes.index')
                ->with('success', 'Employé enregistré avec succès.');
        }
    }
    // ➤ FORMULAIRE D'EDITION
    public function edit($id)
    {
        $employe = Employe::findOrFail($id);
        return view('employes.edit', compact('employe'));
    }
    // ➤ MISE À JOUR
    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);
        $validation = Validator::make($request->all(), [
            'nom_complet' => 'required|min:3',
            'telephone' => 'nullable',
            'email' => 'nullable|email',
            'fonction' => 'nullable',
            'direction' => 'nullable',
            'photo' => 'nullable|image|max:2048'
        ]);
        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        } else {
            $employe->nom_complet = $request->nom_complet;
            $employe->telephone = $request->telephone;
            $employe->email = $request->email;
            $employe->fonction = $request->fonction;
            $employe->direction = $request->direction;
            // Upload de la nouvelle photo si existe
            if ($request->file('photo')) {
                $file = $request->file('photo');
                $uploadDestination = "images/employes";
                $originalExtensions = $file->getClientOriginalExtension();
                $originalName = time() . "." . $originalExtensions;
                $file->move($uploadDestination, $originalName);
                $employe->photo = $originalName;
            }
            $employe->save();
            return redirect()->back()->with('success', 'Employé modifié avec succès.');
        }
    }

    public function search(Request $request)
    {
        $query = Employe::query();
        if (!empty($request->nom_complet)) {
            $query->where('nom_complet', 'LIKE', '%' . $request->nom_complet . '%');
        }
        if (!empty($request->telephone)) {
            $query->where('telephone', 'LIKE', '%' . $request->telephone . '%');
        }
        if (!empty($request->email)) {
            $query->where('email', 'LIKE', '%' . $request->email . '%');
        }
        $employes = $query->get();
        return view('employes.index', compact('employes'));
    }

    public function destroy($id)
    {
        $employe = Employe::findOrFail($id);
        $employe->delete();

        return redirect()->route('employes.index')
            ->with('success', 'Employé supprimé avec succès.');
    }

    public function imprimerListe()
    {
        $employes = Employe::all();

        $pdf = Pdf::loadView('employes.pdf', compact('employes'))
                ->setPaper('A4', 'portrait');

        return $pdf->stream('liste_employes.pdf');
    }
}
