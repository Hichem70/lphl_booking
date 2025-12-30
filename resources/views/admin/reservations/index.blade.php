@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="m-5 fw-bold">جميع الحجوزات</h1>

    <div class="mb-3">
        <a href="{{ route('reservations.exportExcel') }}" class="btn btn-success">تصدير Excel</a>
        <a href="{{ route('reservations.exportPDF') }}" class="btn btn-danger">تصدير PDF</a>
    </div>

    <table id="reservations-table" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>المدرس</th>
                <th>القسم</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
            <tr>
                <td>{{ $reservation->user->nom }} {{ $reservation->user->prenom }}</td>
                <td>{{ $reservation->classe->nom }}</td>
                <td>{{ $reservation->dateExam->date_exam }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <script>
    $(document).ready(function() {
        $('#reservations-table').DataTable({
            "language": {
                "url": "{{ asset('vendor/datatables/lang/arabic.json') }}"
            },
            "ordering": true,
            "paging": true,
            "searching": true
        });
    });
</script>

</div>
@endsection
