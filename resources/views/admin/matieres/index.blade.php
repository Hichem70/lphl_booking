@extends('layouts.app')

@section('content')
<div class="container" dir="rtl">
    <h1>المواد</h1>
    <a href="{{ route('matieres.create') }}" class="btn btn-primary mb-3">إضافة مادة</a>

    <!--FORM IMPORTATION EXCEL -->

        <div class="container mt-5 mb-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header text-center fw-bold">
                        📥 استيراد المواد (Excel)
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.matieres.import') }}" 
                            method="POST" 
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3 text-end">
                                <label class="form-label fw-bold">
                                    ملف Excel
                                </label>
                                <input type="file"
                                    name="file"
                                    class="form-control"
                                    accept=".xlsx,.xls"
                                    required>
                                <small class="text-muted">
                                    يجب أن يحتوي الملف على عمود واحد فقط باسم <strong>nom</strong>
                                </small>
                            </div>

                            <div class="d-grid mt-4">
                                <button class="btn btn-primary">
                                    ⬆️ استيراد
                                </button>
                            </div>

                        </form>

                    </div>

                    <div class="card-footer text-center text-muted">
                        صيغة الملفات المقبولة: XLS / XLSX
                    </div>
                </div>

            </div>
        </div>
</div>



    <table class="table table-bordered text-end">
        <thead>
            <tr>
                <th>رمز المادة</th>
                <th>بيان المادة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matieres as $matiere)
            <tr>
                <td>{{ $matiere->id }}</td>
                <td>{{ $matiere->nom }}</td>
                <td>
                    <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                    <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" style="display:inline-block;">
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
