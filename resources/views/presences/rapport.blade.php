<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport des Présences</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>Rapport des Présences</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Téléphone</th>
                <th>Date</th>
                <th>Jour</th>
                <th>Heure d'arrivée</th>
                <th>Heure de départ</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($presences as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->employe->nom_complet }}</td>
                    <td>{{ $p->employe->telephone }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->created_at->locale('fr')->dayName }}</td>
                    <td>{{ $p->heureArrive }}</td>
                    <td>{{ $p->heureDepar }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Aucune présence trouvée</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
