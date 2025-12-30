@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="m-5">
       قائمة أقسام الأستاذ(ة): <b>{{ $user->nom }} {{ $user->prenom }}</b> 
    </h3>

    

    <div class="container my-4">
    <div class="card shadow-sm p-4 rounded-4 bg-light">
        <h4 class="mb-3 text-center fw-bold">تعديل قائمة الأقسام</h4>

        <form method="POST" action="{{ route('admin.teachers.classes.update', $user) }}">
            @csrf

            <div class="mb-3">
                
                <div class="row">
                    @foreach($classes as $classe)
                        <div class="col-md-4 col-sm-6">
                            <div class="form-check mb-2">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="classe-{{ $classe->id }}"
                                    name="classes[]"
                                    value="{{ $classe->id }}"
                                    {{ $user->classes->contains($classe->id) ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="classe-{{ $classe->id }}">
                                    {{ $classe->nom }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3 w-100">
                حفظ
            </button>
        </form>
    </div>
</div>


</div>
@endsection
