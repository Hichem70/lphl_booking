<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Niveau;
use App\Models\DateExam;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DatesExamsImport;


class DateExamController extends Controller
{
    public function index()
    {
        $dates = DateExam::with('niveau')->orderBy('date_exam', 'asc')->get();
        return view('admin.dates_exams.index', compact('dates'));
    }

    // Afficher le formulaire
    public function create()
    {
        $niveaux = Niveau::all();
        return view('admin.dates_exams.create', compact('niveaux'));
    }

    // Enregistrer les dates
    public function store(Request $request)
    {
        $request->validate([
            'niveau_id' => 'required|exists:niveaux,id',
            'dates' => 'required|array',
            'dates.*' => 'nullable|date',
        ]);

        foreach ($request->dates as $date) {
            if ($date) {
                DateExam::create([
                    'niveau_id' => $request->niveau_id,
                    'date_exam' => $date,
                ]);
            }
        }

        return back()->with('success', 'تمت إضافة التواريخ بنجاح');
    }


    // Afficher le formulaire d'édition
    public function edit(DateExam $date)
    {
        $niveaux = Niveau::all();
        return view('admin.dates_exams.edit', compact('date', 'niveaux'));
    }

    // Mettre à jour la date
    public function update(Request $request, DateExam $date)
    {
        $request->validate([
            'niveau_id' => 'required|exists:niveaux,id',
            'date_exam' => 'required|date',
        ]);

        $date->update([
            'niveau_id' => $request->niveau_id,
            'date_exam' => $request->date_exam,
        ]);

        return redirect()->route('admin.dates-exams.index')
                        ->with('success', 'تم تحديث التاريخ بنجاح');
    }

    // Supprimer une date
    public function destroy(DateExam $date)
    {
        $date->delete();

        return redirect()->route('admin.dates-exams.index')
                        ->with('success', 'تم حذف التاريخ بنجاح');
    }


    // FONCTIONALITE IMPORT FICHIER EXCEL POUR AJOUTER LES DATES D'EXAMENS RAPIDEMENT

    /**
     * IMPORTANT:
     * Le fichier Excel à remplir doit contenir deux colonnes: niveau_id et date_exam
     */

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new DatesExamsImport, $request->file('file'));

        return back()->with('success', 'تم استيراد التواريخ بنجاح');
    }


    
}
