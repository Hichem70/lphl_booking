@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h1>المستويات</h1>
    <br>
    <a href="{{ route('niveaux.create') }}" class="btn btn-primary mb-3">إضافة مستوى</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ع/ر</th>
                <th>بيان المستوى</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($niveaux as $niveau)
            <tr>
                <td>{{ $niveau->id }}</td>
                <td>{{ $niveau->nom }}</td>
                <td>
                    <a href="{{ route('niveaux.edit', $niveau->id) }}" class="btn btn-warning btn-sm">تغيير</a>
                    <form action="{{ route('niveaux.destroy', $niveau->id) }}" method="POST" style="display:inline-block;">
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
