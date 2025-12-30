@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header text-center fw-bold">
                    👨‍🏫 استيراد الأساتذة (Excel)
                </div>

                <div class="card-body text-center">
                    <p class="text-muted mb-4">
                        يمكنك استيراد عدة أساتذة دفعة واحدة عبر ملف Excel
                    </p>

                    <form method="POST"
                        action="{{ route('admin.teachers.import.form.store') }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3 text-end">
                            <input type="file"
                                name="file"
                                class="form-control"
                                required>

                            <button class="btn btn-primary w-100">
                                ⬆️ استيراد
                            </button>

                        </div>
                    </form>

                    <small class="text-muted d-block mt-3">
                        <a href="{{ asset('templates/teachers.xlsx') }}">تحميل مثال ملف</a>
                    </small>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
