@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="m-5 text-xl fw-bold">حجوزاتي</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>القسم</th>
                <th>التاريخ</th>
                <th>الإجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $reservation)
            <tr>
                <td>{{ $reservation->classe->nom }}</td>
                <td>{{ $reservation->dateExam->date_exam }}</td>
                <td>
                    <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الإلغاء؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">إلغاء</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($reservations->isEmpty())
        <p>لم تقم بأي حجوزات بعد.</p>
    @endif
</div>
@endsection



     

