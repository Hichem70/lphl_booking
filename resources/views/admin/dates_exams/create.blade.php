@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="fw-bold mb-4">إضافة تواريخ الامتحانات حسب المستوى</h2>

    <form method="POST" action="{{ route('admin.dates-exams.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">المستوى</label>
            <select name="niveau_id" class="form-select" required>
                <option value="">-- اختر المستوى --</option>
                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}">{{ $niveau->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">تواريخ الامتحانات</label>

            <div id="dates-wrapper">
                <div class="input-group mb-2">
                    <input type="date" name="dates[]" class="form-control" required>
                    <button type="button" class="btn btn-danger remove-date">✖</button>
                </div>
            </div>

            <button type="button" id="add-date" class="btn btn-success btn-sm mt-2">
                + إضافة تاريخ
            </button>
        </div>

        <button class="btn btn-primary mt-3">حفظ</button>
    </form>
</div>

<script>
document.getElementById('add-date').addEventListener('click', function () {
    const wrapper = document.getElementById('dates-wrapper');

    const div = document.createElement('div');
    div.classList.add('input-group', 'mb-2');

    div.innerHTML = `
        <input type="date" name="dates[]" class="form-control" required>
        <button type="button" class="btn btn-danger remove-date">✖</button>
    `;

    wrapper.appendChild(div);
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-date')) {
        e.target.parentElement.remove();
    }
});
</script>
@endsection
