@extends('layouts.app')


@section('content')
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight m-5">
            {{ __('لوحة التحكم') }}
        </h2>

        <div class="container my-4">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">عدد الفصول</h5>
                            <p class="card-text display-4">{{ $totalClasses }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">عدد الأساتذة</h5>
                            <p class="card-text display-4">{{ $totalTeachers }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">عدد الحجوزات</h5>
                            <p class="card-text display-4">{{ $totalReservations }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection