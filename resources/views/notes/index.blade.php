{{-- resources/views/notes/index.blade.php --}}

@extends('layouts.app')

@section('content')
    <h1>Mes notes</h1>

    @if($notes->isEmpty())
        <p>Aucune note pour le moment.</p>
    @else
        <ul>
            @foreach($notes as $note)
                <li>
                    {{ $note->matiere->nom_matiere ?? 'Matière inconnue' }} :
                    <strong>{{ $note->valeur }}</strong>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
