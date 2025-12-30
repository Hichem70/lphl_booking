@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>الأقسام</h1>
    <a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">إضافة قسم</a>

    <!--FORM IMPORTATION EXCEL -->

    <div class="container">
        <h3>استيراد الأقسام من ملف إكسيل</h3>

        <form action="{{ route('admin.classes.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="file" class="form-label">اختر الملف</label>
                <input type="file" name="file" id="file" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">استيراد</button>
        </form>
    </div>

     <!--TABLE D'AFFICHAGE DES CLASSES -->

    <table class="table table-bordered text-end">
        <thead>
            <tr>
                <th>ع/ر</th>
                <th>اسم القسم</th>
                <th>المستوى</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classes as $classe)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $classe->nom }}</td>
                <td>{{ $classe->niveau->nom }}</td>
                <td>
                    <a href="{{ route('classes.edit', $classe->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                    <form action="{{ route('classes.destroy', $classe->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
