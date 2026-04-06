<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 120px 25px 80px 25px;
        }

        /* En-tête */
        header {
            position: fixed;
            top: -100px;
            left: 0;
            right: 0;
            height: 80px;
            text-align: center;
        }

        /* Pied de page */
        footer {
            position: fixed;
            bottom: -60px;
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #444;
            padding: 8px;
            font-size: 14px;
        }
        table th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>

<header>
    <img src="{{ public_path('assets/img/yetemali.jpeg') }}" width="90" style="float:left;">
    <h2>Liste des Directions / Agences</h2>
</header>

<footer>
    <hr>
    <p>Document généré le : {{ date('d/m/Y H:i') }} —Yètè Mali| Page <span class="page"></span></p>
</footer>

<main>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom Direction</th>
                <th>Responsable</th>
                <th>Lieu</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
        @foreach($agences as $agence)
            <tr>
                <td>{{ $agence->id }}</td>
                <td>{{ $agence->nom }}</td>
                <td>{{ $agence->responsable }}</td>
                <td>{{ $agence->lieu }}</td>
                <td>{{ $agence->contact }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</main>

</body>
</html>
