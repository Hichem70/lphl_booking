@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1 class="m-5 text-xl fw-bold">حجز امتحان</h>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf
        <div class="mb-3 mt-5">
            <label for="class_id" class="form-label">اختر القسم </label>
            <select name="classe_id" id="class_id" class="form-control" required>
                <option value="">اختر القسم</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 mt-5">
            <label for="date_exam_id" class="form-label">اختر التاريخ</label>
            <select name="date_exam_id" id="date_exam_id" class="form-control" required>
                <option value="">اختر التاريخ</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">حجز</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('class_id').addEventListener('change', function(){
    let class_id = this.value;
    let dateSelect = document.getElementById('date_exam_id');
    dateSelect.innerHTML = '<option value="">تحميل...</option>';

    fetch('/reservations/get-dates?class_id=' + class_id)
    .then(response => response.json())
    .then(data => {
        dateSelect.innerHTML = '<option value="">اختر التاريخ</option>';
        data.forEach(date => {
            dateSelect.innerHTML += `<option value="${date.id}">${date.date_exam}</option>`;
        });
    });

});
</script>
@endsection
