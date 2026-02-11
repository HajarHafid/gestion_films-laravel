@extends('template')

@section('content')

<div class="card shadow">
<div class="card-header bg-primary text-white">
    Création d'un film
</div>

<div class="card-body">

<form action="{{ route('films.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Category</label>
    <select class="form-select" name="category_id" required>
        <option value="">-- choose category --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Titre</label>
    <input class="form-control @error('title') is-invalid @enderror"
           type="text"
           name="title"
           value="{{ old('title') }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Année</label>
    <input class="form-control"
           type="number"
           name="year"
           value="{{ old('year') }}"
           min="1950"
           max="{{ date('Y') }}">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control"
              name="description"
              rows="4">{{ old('description') }}</textarea>
</div>

<button class="btn btn-success">Enregistrer</button>

</form>
</div>
</div>

@endsection
