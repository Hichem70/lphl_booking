@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier Niveau</h1>
    <form action="{{ route('niveaux.update', $niveau->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du niveau</label>
            <input type="text" name="nom" class="form-control" value="{{ $niveau->nom }}" required>
        </div>
        <button type="submit" class="btn btn-success">Modifier</button>
    </form>
</div>
@endsection
