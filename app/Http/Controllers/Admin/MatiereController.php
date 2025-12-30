<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use Illuminate\Http\Request;
use App\Imports\MatiereImport;
use Maatwebsite\Excel\Facades\Excel;


class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::all();
        return view('admin.matieres.index', compact('matieres'));
    }

    public function create()
    {
        return view('admin.matieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Matiere::create($request->all());

        return redirect()->route('matieres.index')->with('success', 'تم إضافة المادة بنجاح');
    }

    public function edit(Matiere $matiere)
    {
        return view('admin.matieres.edit', compact('matiere'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $matiere->update($request->all());

        return redirect()->route('matieres.index')->with('success', 'تم تعديل المادة بنجاح');
    }

    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('matieres.index')->with('success', 'تم حذف المادة بنجاح');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new MatiereImport, $request->file('file'));

        return redirect()->route('matieres.index')->with('success', 'تمّ استيراد المواد بنجاح');
    }
}
