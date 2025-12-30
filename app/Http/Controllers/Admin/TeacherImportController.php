<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\TeachersImport;


class TeacherImportController extends Controller
{
    public function store(Request $request)
    {
        

        $request->validate([
        'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new TeachersImport, $request->file('file'));

        return redirect()->back()
            ->with('success', '✅ Enseignants importés avec succès !');
        }
}
