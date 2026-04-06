<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            width: 80px;
            height: 80px;
        }

        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
        }

        th {
            background: #000;
            color: #fff;
        }
    </style>
</head>

<body>

<div class="header">
    <img src="{{ public_path('assets/img/yetemali.jpeg') }}" alt="Logo">
    <h3>RAPPORT DES PRÉSENCES</h3>
</div>

<table>
    <thead>
        <tr>
            <th>Employé</th>
            <th>Téléphone</th>
            <th>Département</th>
            <th>Jour</th>
            <th>Heure arrivée</th>
            <th>Heure départ</th>
            <th>Statut</th>
        </tr>
    </thead>

    <tbody>
        @foreach($presences as $p)
        <tr>
            <td>{{ $p->employe->nom_complet }}</td>
            <td>{{ $p->employe->telephone }}</td>
            <td>{{ $p->departement }}</td>
            <td>{{ \Carbon\Carbon::parse($p->jour)->translatedFormat('l d/m/Y') }}</td>
            <td>{{ $p->heure_arrive }}</td>
            <td>{{ $p->heure_depart ?? '---' }}</td>
            <td>{{ $p->statut }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <strong>Document généré automatiquement — {{ date('d/m/Y H:i') }}</strong>
</div>

</body>
</html>
