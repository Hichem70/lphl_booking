@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>إضافة مادة جديدة</h1>
    <form action="{{ route('matieres.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">اسم المادة</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">إضافة</button>
    </form>
</div>
@endsection
