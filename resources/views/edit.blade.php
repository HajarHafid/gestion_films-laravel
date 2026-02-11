@extends('template')

@section('content')

<div class="card shadow">
<div class="card-header bg-warning">
    Modification d'un film
</div>

<div class="card-body">

<form action="{{ route('films.update', $film) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Titre</label>
    <input class="form-control"
           type="text"
           name="title"
           value="{{ old('title', $film->title) }}">
</div>

<div class="mb-3">
    <label class="form-label">Année</label>
    <input class="form-control"
           type="number"
           name="year"
           value="{{ old('year', $film->year) }}">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control"
              name="description"
              rows="4">{{ old('description', $film->description) }}</textarea>
</div>

<button class="btn btn-primary">Mettre à jour</button>

</form>
</div>
</div>

@endsection
