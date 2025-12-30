@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>إضافة قسم جديد</h1>
    <form action="{{ route('classes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">اسم القسم</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="niveau_id" class="form-label">المستوى</label>
            <select name="niveau_id" class="form-control" required>
                <option value="">اختر المستوى</option>
                @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}">{{ $niveau->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">إضافة</button>
    </form>
</div>
@endsection
