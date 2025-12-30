@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">تعديل التاريخ</h2>

    <form method="POST" action="{{ route('admin.dates-exams.update', $date->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">المستوى</label>
            <select name="niveau_id" class="form-select" required>
                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}" {{ $date->niveau_id == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">التاريخ</label>
            <input type="date" name="date_exam" class="form-control" value="{{ $date->date_exam }}" required>
        </div>

        <button class="btn btn-primary mt-2">حفظ التعديلات</button>
    </form>
</div>
@endsection
