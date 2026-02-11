@extends('template')

@section('content')

@if(session()->has('info'))
<div class="alert alert-success">
    {{ session('info') }}
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <select class="form-select" onchange="window.location.href=this.value">
            <option value="{{ route('films.index') }}"
                @unless($slug) selected @endunless>
                Toutes catégories
            </option>

            @foreach($categories as $category)
                <option
                    value="{{ route('films.category', $category->slug) }}"
                    {{ $slug == $category->slug ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <a class="btn btn-primary" href="{{ route('films.create') }}">
        ➕ Créer un film
    </a>

</div>

<div class="card shadow-sm">
<div class="card-body p-0">
<table class="table table-hover mb-0">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Titre</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

@foreach($films as $film)
<tr>
<td>{{ $film->id }}</td>
<td>{{ $film->title }}</td>
<td>
    <a class="btn btn-sm btn-info" href="{{ route('films.show',$film) }}">Voir</a>
    <a class="btn btn-sm btn-warning" href="{{ route('films.edit',$film) }}">Modifier</a>

    <form method="POST" action="{{ route('films.destroy',$film) }}" class="d-inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce film ?')">
            Supprimer
        </button>
    </form>
</td>
</tr>
@endforeach

</tbody>
</table>
</div>
</div>

<div class="mt-4">
    {{ $films->links('pagination::bootstrap-5') }}
</div>

@endsection
