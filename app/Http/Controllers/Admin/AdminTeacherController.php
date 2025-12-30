<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Classe;

class AdminTeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')
        ->with(['classes', 'matiere'])
        ->get();

        return view('admin.teachers.index', compact('teachers'));
    }


    public function editClasses(User $user)
    {
        $classes = Classe::all();

        return view('admin.teachers.edit', compact('user', 'classes'));
    }

    public function updateClasses(Request $request, User $user)
    {
        $request->validate([
            'classes' => 'nullable|array',
            'classes.*' => 'exists:classes,id',
        ]);

        $user->classes()->sync($request->classes ?? []);

        return redirect()->back()->with('success', 'تم التسجيل بنجاح!');
    }


}
