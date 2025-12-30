<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classe;
use App\Models\User;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index() {
        $totalClasses = Classe::count();
        $totalTeachers = User::count();
        $totalReservations = Reservation::count();

        return view('dashboard', compact('totalClasses', 'totalTeachers', 'totalReservations'));
    }
}
