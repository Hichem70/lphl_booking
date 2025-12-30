@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>تعديل المادة</h1>
    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">اسم المادة</label>
            <input type="text" name="nom" class="form-control" value="{{ $matiere->nom }}" required>
        </div>
        <button type="submit" class="btn btn-success">تعديل</button>
    </form>
</div>
@endsection
