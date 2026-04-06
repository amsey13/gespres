<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;
use App\Models\Presence;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PresencesExport;


class PresenceController extends Controller
{
    public function verifyApi(Request $request)
    {
        try {
            Log::info('API Flutter : Début de la vérification de présence');

            // 1. Vérifier la photo reçue
            $photoData = $request->input('photo');

            if (!$photoData) {
                return response()->json([
                    'success' => false,
                    'error' => 'Aucune image reçue'
                ], 400);
            }

            // Supprimer prefixe data:image
            if (Str::startsWith($photoData, 'data:image')) {
                $photoData = explode(',', $photoData)[1];
            }

            $photoBinary = base64_decode($photoData);
            if (!$photoBinary) {
                return response()->json([
                    'success' => false,
                    'error' => 'Base64 invalide'
                ], 400);
            }

            // 2. Enregistrer image capturée de manière temporaire
            $filename = 'captured_' . uniqid() . '.png';
            $tempPath = storage_path('app/public/' . $filename);
            Storage::disk('public')->put($filename, $photoBinary);

            // 3. Récupérer les employés avec photos
            $employes = Employe::whereNotNull('photo')->get();
            $matchedEmploye = null;

            // 4. Face++ config
            $client = new \GuzzleHttp\Client();
            $url = "https://api-us.faceplusplus.com/facepp/v3/compare";

            foreach ($employes as $emp) {

                // Récupérer chemin réel des photos employés
                $stored = public_path("images/employes/" . $emp->photo);

                if (!file_exists($stored)) continue;

                try {
                    $response = $client->post($url, [
                        'multipart' => [
                            ['name' => 'api_key', 'contents' => env('FACEPP_API_KEY')],
                            ['name' => 'api_secret', 'contents' => env('FACEPP_API_SECRET')],
                            ['name' => 'image_file1', 'contents' => fopen($stored, 'r')],
                            ['name' => 'image_file2', 'contents' => fopen($tempPath, 'r')],
                        ]
                    ]);

                    $result = json_decode($response->getBody(), true);

                    if (isset($result['confidence']) && $result['confidence'] > 80) {
                        $matchedEmploye = $emp;
                        break;
                    }

                } catch (\Exception $e) {
                    continue;
                }
            }

            // Supprimer photo temporaire
            Storage::disk('public')->delete($filename);

            // Si aucun match
            if (!$matchedEmploye) {
                return response()->json([
                    'success' => false,
                    'error' => 'Aucun employé reconnu'
                ], 404);
            }

            // === GESTION PRÉSENCE ===

            $today = now()->toDateString();
            $time = now()->toTimeString();

            $lastPresence = Presence::where('employe_id', $matchedEmploye->id)
                ->orderBy('jour', 'desc')
                ->orderBy('created_at', 'desc')
                ->first();

            $message = "";
            $isArrival = false;

            if ($lastPresence) {

                if ($lastPresence->jour == $today) {

                    // Départ non encore enregistré
                    if (!$lastPresence->heure_depart) {
                        $lastPresence->heure_depart = $time;
                        $lastPresence->statut = "Sorti";
                        $lastPresence->save();

                        $message = "Départ enregistré à $time";

                    } else {
                        // Déjà départ → nouvelle arrivée
                        $presence = Presence::create([
                            'employe_id' => $matchedEmploye->id,
                            'departement' => $matchedEmploye->direction,
                            'jour' => $today,
                            'heure_arrive' => $time,
                            'statut' => "Présent"
                        ]);
                        $isArrival = true;
                        $message = "Nouvelle arrivée enregistrée à $time";
                    }

                } else {
                    // Autre jour → nouvelle arrivée
                    $presence = Presence::create([
                        'employe_id' => $matchedEmploye->id,
                        'departement' => $matchedEmploye->direction,
                        'jour' => $today,
                        'heure_arrive' => $time,
                        'statut' => "Présent"
                    ]);
                    $isArrival = true;
                    $message = "Arrivée enregistrée à $time";
                }

            } else {
                // Première présence
                $presence = Presence::create([
                    'employe_id' => $matchedEmploye->id,
                    'departement' => $matchedEmploye->direction,
                    'jour' => $today,
                    'heure_arrive' => $time,
                    'statut' => "Présent"
                ]);
                $isArrival = true;
                $message = "Arrivée enregistrée à $time";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'is_arrival' => $isArrival,
                'employe' => [
                    'id' => $matchedEmploye->id,
                    'nom' => $matchedEmploye->nom_complet,
                    'departement' => $matchedEmploye->direction,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur API présence: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur : ' . $e->getMessage()
            ], 500);
        }
    }


    public function index()
    {
        $presences = Presence::with('employe')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('presences.index', compact('presences'));
    }


    public function rapportJournalier()
    {
        $date = now()->toDateString();
        $presences = Presence::whereDate('jour', $date)->get();
        $pdf = Pdf::loadView('presences.presences', compact('presences', 'date'));
        return $pdf->download("rapport_journalier_$date.pdf");
    }

    public function rapportMensuel()
    {
        $mois = now()->format('Y-m');
        $presences = Presence::where('jour', 'LIKE', "$mois%")->get();
        $pdf = Pdf::loadView('presences.presences', compact('presences', 'mois'));
        return $pdf->download("rapport_mensuel_$mois.pdf");
    }

    public function scanner()
    {
        return view('presences.presences'); // ta vue blade
    }

     public function search(Request $request)
    {
        $query = Presence::with('employe');

        if ($request->filled('nom_complet')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('nom_complet', 'like', '%' . $request->nom_complet . '%');
            });
        }

        if ($request->filled('telephone')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('telephone', 'like', '%' . $request->telephone . '%');
            });
        }

        $presences = $query->orderBy('jour', 'desc')->get();

        return view('presences.index', compact('presences'));
    }

    public function printPdf(Request $request)
    {
        $query = Presence::with('employe');

        // Recherche par nom complet
        if ($request->filled('nom_complet')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('nom_complet', 'like', '%' . $request->nom_complet . '%');
            });
        }

        // Recherche par téléphone
        if ($request->filled('telephone')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('telephone', 'like', '%' . $request->telephone . '%');
            });
        }

        $presences = $query->orderBy('jour', 'desc')->get();

        // Génération du PDF
        $pdf = PDF::loadView('presences.pdf', [
            'presences' => $presences
        ])->setPaper('A4', 'portrait');

        return $pdf->stream('liste_presences.pdf');
    }

    public function rapportParPeriode(Request $request)
    {
        $query = Presence::with('employe');

        // 🔍 Filtre par nom complet
        if ($request->filled('nom_complet')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('nom_complet', 'LIKE', '%' . $request->nom_complet . '%');
            });
        }

        // 🔍 Filtre par téléphone
        if ($request->filled('telephone')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('telephone', 'LIKE', '%' . $request->telephone . '%');
            });
        }

        // 🔍 Filtre par jour précis (format: 2025-11-29)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // 🔍 Filtre par mois et année (format: 2025-11)
        if ($request->filled('mois')) {
            $mois = substr($request->mois, 5, 2);
            $annee = substr($request->mois, 0, 4);

            $query->whereMonth('created_at', $mois)
                ->whereYear('created_at', $annee);
        }

        // 🔍 Filtre par année seule
        if ($request->filled('annee')) {
            $query->whereYear('created_at', $request->annee);
        }

        // Récupération finale
        $presences = $query->orderBy('created_at', 'desc')->get();

        return view('presences.rapport', compact('presences'));
    }

    public function rapportPDF(Request $request)
    {
        $query = Presence::with('employe');

        // 🔍 Filtre par nom complet
        if ($request->filled('nom_complet')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('nom_complet', 'LIKE', '%' . $request->nom_complet . '%');
            });
        }

        // 🔍 Filtre par téléphone
        if ($request->filled('telephone')) {
            $query->whereHas('employe', function ($q) use ($request) {
                $q->where('telephone', 'LIKE', '%' . $request->telephone . '%');
            });
        }

        // 🔍 Filtre par jour
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        // 🔍 Filtre par mois (YYYY-MM)
        if ($request->filled('mois')) {
            $mois = substr($request->mois, 5, 2);
            $annee = substr($request->mois, 0, 4);

            $query->whereMonth('created_at', $mois)
                ->whereYear('created_at', $annee);
        }
        // 🔍 Filtre par année seule
        if ($request->filled('annee')) {
            $query->whereYear('created_at', $request->annee);
        }
        // Récupération finale
        $presences = $query->orderBy('created_at', 'desc')->get();
        // Génération PDF
        $pdf = Pdf::loadView('presences.rapport', compact('presences'))
                ->setPaper('A4', 'portrait');
        return $pdf->download('rapport_presences.pdf');
    }

}
