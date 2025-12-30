@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h1>إضافة مستوى</h1><br>
    <form action="{{ route('niveaux.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">بيان المستوى</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">إضافة</button>
    </form>
</div>
@endsection
