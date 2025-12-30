@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">جميع تواريخ الامتحانات</h2>

    <a href="{{ route('admin.dates-exams.create') }}" class="btn btn-primary mb-3">إضافة تاريخ +</a>

    <form action="{{ route('admin.dates-exams.import') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="input-group">
            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
            <button class="btn btn-success" type="submit">استيراد من Excel</button>
        </div>
    </form>


    @if($dates->isEmpty())
        <div class="alert alert-info">لا توجد تواريخ مسجلة حتى الآن.</div>
    @else
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>المستوى</th>
                    <th>التاريخ</th>
                    <th>الاجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dates as $date)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $date->niveau->nom }}</td>
                        <td>{{ $date->date_exam }}</td>
                        <td>
                            <a href="{{ route('admin.dates-exams.edit', $date->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                            <form action="{{ route('admin.dates-exams.destroy', $date->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                    حذف
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <script>
        $(document).ready(function() {
            $('table').DataTable({
                "language": {
                    "url": "{{ asset('vendor/datatables/lang/arabic.json') }}"
                },
                "ordering": true,
                "paging": true,
                "searching": true
            });
        });
</script>

    @endif
</div>
@endsection
