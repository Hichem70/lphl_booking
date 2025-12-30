<!DOCTYPE html>
<html lang="ar" dir="rtl" style="height: 100%;">
<head>
    <meta charset="UTF-8">
    <title>منظومة سارينا لحجز مواعيد الامتحانات </title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: 'DejaVu Sans', sans-serif;
            background-color: #f8f9fa;
        }

        .content {
            flex: 1; /* Prend tout l'espace restant */
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 60px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 10px;
            margin-bottom: 40px;
        }

        /* Cards */
        .card {
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        footer a {
            color: #ffc107;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <!-- Logo + nom -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
            منظومة حجز مواعيد الامتحانات           
        </a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="تبديل التنقل">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                

                @if(Auth::check())
                  <span style="color: #ffffff">اسم و لقب المستخدم الحالي: {{ Auth::user()->nom }} {{ Auth::user()->prenom }}</span> 
               
                @endif

                
            </ul>
        </div>
    </div>
</nav>


<!-- Contenu principal -->

<div class="content container mt-5" >
    <!-- Hero -->
    <div class="hero">
        <h1>المعهد النموذجي بحمام الأنف</h1>
        <p>مكتب ناظر الدراسات</p>
    </div>

    <!-- Cards -->
    <div class="row text-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">خاص بالإدارة</h5>
                    <p class="card-text">إدارة المدرسين، الفصول, المواد والمواعيد</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">دخول</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">خاص بالمدرس</h5>
                    <p class="card-text">عرض المواعيد، الحجز، وإلغاء الحجوزات</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-success">دخول</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <p>© 2025 جميع الحقوق محفوظة. المعهد النموذجي بحمام الأنف - مكتب الناظر</p>
        
    </div>
</footer>

<!-- Bootstrap JS (offline) -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>