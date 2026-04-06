<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 0; }
        header { text-align: center; margin-bottom: 20px; }
        footer { position: fixed; bottom: 0; left: 0; right: 0; height: 50px; text-align: center; font-size: 10px; color: #555; border-top: 1px solid #ccc; padding-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .logo { width: 80px; height: auto; }
        .entete-info { text-align: right; font-size: 12px; }
    </style>
</head>
<body>

    <!-- ENTÊTE -->
    <header>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <img src="{{ public_path('assets/img/yetemali.jpeg') }}" alt="Logo" class="logo">
            </div>
            <div class="entete-info">
                <strong>Yètè Mali</strong><br>
                Adresse : 123 Kipé centre emeteur, Ratoma<br>
                Téléphone : +224 000 000 000<br>
                Email : contact@yetemali.com
            </div>
        </div>
        <h2>Liste des employés</h2>
    </header>

    <!-- CONTENU -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Matricule</th>
                <th>Nom complet</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Fonction</th>
                <th>Direction</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employes as $index => $emp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $emp->matricule }}</td>
                    <td>{{ $emp->nom_complet }}</td>
                    <td>{{ $emp->telephone }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->fonction }}</td>
                    <td>{{ $emp->direction }}</td>
                    <td>{{ $emp->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- PIED DE PAGE -->
    <footer>
        &copy; {{ date('Y') }} Yète Mali - Tous droits réservés
    </footer>

</body>
</html>
