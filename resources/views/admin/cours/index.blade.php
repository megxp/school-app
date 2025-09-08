@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Gestion des cours</h1>

    <a href="{{ route('admin.cours.create') }}" class="btn btn-primary mb-3">+ Nouveau cours</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Professeur</th>
                <th>Crédit</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cours as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->nom }}</td>
                    <td>{{ $c->professeur->name ?? '—' }}</td>
                    <td>{{ $c->credit }}</td>
                    <td>
                        <a href="{{ route('admin.cours.edit', $c->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('admin.cours.destroy', $c->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce cours ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Aucun cours trouvé</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
