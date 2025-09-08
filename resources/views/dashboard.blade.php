@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container py-4">
    @if(auth()->user()->isAdmin())
        @include('dashboard.admin')
    @elseif(auth()->user()->isEnseignant())
        @include('dashboard.teacher')
    @else
        @include('dashboard.student')
    @endif
</div>
@endsection
