<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des services</title>

    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        footer {
            position: fixed;
            bottom: 0;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #000;
            width: 100%;
            padding-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            border: 1px solid #333;
            padding: 5px;
            text-align: left;
        }

        table th {
            background: #000;
            color: white;
        }
    </style>
</head>
<body>

    {{-- Entête --}}
    <div class="header">
        <img src="{{ public_path('assets/img/yetemali.jpeg') }}" height="70"><br>
        <strong>LISTE DES SERVICES</strong>
    </div>

    {{-- Contenu --}}
    <table>
        <tr>
            <th>Nom</th>
            <th>Direction</th>
            <th>État</th>
        </tr>

        @foreach($services as $service)
        <tr>
            <td>{{ $service->nom }}</td>
            <td>{{ $service->direction }}</td>
            <td>{{ $service->etat }}</td>
        </tr>
        @endforeach
    </table>

    {{-- Pied de page --}}
    <footer>
        Imprimé le : {{ date('d/m/Y H:i') }}
    </footer>

</body>
</html>
