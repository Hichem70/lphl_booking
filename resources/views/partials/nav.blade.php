<nav class="navbar navbar-expand-lg navbar-light bg-light" dir="rtl">

    <div class="container-fluid">
        
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('classes.index') }}">الأقسام</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('matieres.index') }}">المواد</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('niveaux.index') }}">المستويات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.teachers.classes.show') }}">المدرسين</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dates-exams.index') }}">التواريخ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reservations.index') }}">الحجوزات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.deletionRequests.index') }}">طلبات حذف حساب</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reservations.create') }}">حجز الامتحان</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reservations.myReservations') }}">حجوزاتي</a>
                        </li>
                    @endif

                    
                @endauth

            </ul>
        </div>
    </div>
</nav>
