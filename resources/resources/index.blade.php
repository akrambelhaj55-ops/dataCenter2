<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inventaire Data Center</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .status-available { color: green; font-weight: bold; }
        .status-busy { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Inventaire du Matériel</h1>

    <table>
        <thead>
            <tr>
                <th>Nom du matériel</th>
                <th>Catégorie</th>
                <th>Emplacement</th>
                <th>Spécifications</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resources as $resource)
            <tr>
                <td>{{ $resource->name }}</td>
                <td>{{ $resource->category->name }}</td>
                <td>{{ $resource->location }}</td>
                <td>{{ $resource->specifications }}</td>
                <td class="status-{{ $resource->status }}">{{ $resource->status }}</td>
                <td>
                    <button>Réserver</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>