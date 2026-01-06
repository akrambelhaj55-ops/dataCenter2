@extends('layouts.app')

@section('content')
<div class="py-12 px-6">
    <h1 class="text-2xl font-bold mb-6">Inventaire du Matériel</h1>
    <table class="min-w-full border-collapse">
        </table>
</div>
@endsection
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