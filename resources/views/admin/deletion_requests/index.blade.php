@extends('layouts.app')

@section('content')
<div class="container">
    <h2>طلبات حذف الحساب</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>المدرس</th>
                <th>البريد الإلكتروني</th>
                <th>الرسالة</th>
                <th>وقت الطلب</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            <tr>
                <td>{{ $request->teacher->nom }} {{ $request->teacher->prenom }}</td>
                <td>{{ $request->teacher->email }}</td>
                <td>{{ $request->message }}</td>
                <td>{{ $request->created_at->diffForHumans() }}</td>
                <td>
                    <form method="POST"
                        action="{{ route('admin.deletionRequests.destroy', $request) }}"
                        onsubmit="return confirm('هل أنت متأكد من حذف الحساب؟')">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            حذف الحساب
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
