@extends('template')

@section('content')

<div class="card shadow">
<div class="card-header bg-dark text-white">
    🎬 {{ $film->title }}
</div>

<div class="card-body">
    <p><strong>Année :</strong> {{ $film->year }}</p>
    <p><strong>Description :</strong></p>
    <p>{{ $film->description }}</p>

    <a href="{{ route('films.index') }}" class="btn btn-secondary mt-3">
        ⬅ Retour
    </a>
</div>
</div>

@endsection
