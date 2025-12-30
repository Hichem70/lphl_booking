<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Niveau;
use Illuminate\Http\Request;
use App\Imports\ClassesImport;
use Maatwebsite\Excel\Facades\Excel;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::with('niveau')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $niveaux = Niveau::all();
        return view('admin.classes.create', compact('niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        Classe::create($request->all());

        return redirect()->route('classes.index')->with('success', 'تم إضافة القسم بنجاح');
    }

    public function edit(Classe $classe)
    {
        $niveaux = Niveau::all();
        return view('admin.classes.edit', compact('classe', 'niveaux'));
    }

    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        $classe->update($request->all());

        return redirect()->route('classes.index')->with('success', 'تم تعديل القسم بنجاح');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();
        return redirect()->route('classes.index')->with('success', 'تم حذف القسم بنجاح');
    }

   

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new ClassesImport, $request->file('file'));

        return redirect()->route('classes.index')->with('success', 'تمّ استيراد الصفوف بنجاح');
    }
}
