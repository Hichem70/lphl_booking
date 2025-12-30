@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">قائمة الأساتذة</h3>

    <p class="m-5"><a class="btn btn-success" href="{{ route('admin.teachers.import.form') }}">اضافة الأساتذة<a></p> 
   
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>المادة</th>
                <th>الصفوف</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $teacher)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $teacher->nom }} {{ $teacher->prenom }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>
                        {{ $teacher->matiere?->nom ?? '-' }}
                    </td>
                    <td>
                        {{ $teacher->classes->count() }}
                    </td>
                    <td>
                        <a href="{{ route('admin.teachers.classes.edit', $teacher) }}"
                           class="btn btn-sm btn-primary">
                            تعديل الصفوف
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">لا يوجد أساتذة</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
