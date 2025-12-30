@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>تعديل القسم</h1>
    <form action="{{ route('classes.update', $classe->id) }}" method="POST">

        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">اسم القسم</label>
            <input type="text" name="nom" class="form-control" value="{{ $classe->nom }}" required>
        </div>
        <div class="mb-3">
            <label for="niveau_id" class="form-label">المستوى</label>
            <select name="niveau_id" class="form-control" required>
                @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}" {{ $classe->niveau_id == $niveau->id ? 'selected' : '' }}>
                    {{ $niveau->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">تعديل</button>
    </form>
</div>
@endsection
