<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Classe;
use App\Models\DateExam;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReservationsExport;

use Mpdf\Mpdf;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'classe', 'dateExam'])->get();

        return view('admin.reservations.index', compact('reservations'));
    }


    public function myReservations()

    {
        $user_id = auth()->id();

        $reservations = Reservation::with(['classe', 'dateExam'])
                        ->where('user_id', $user_id)
                        ->get();

        return view('reservations.myReservations', compact('reservations'));
    }

    public function create()
    {
        // Récupère uniquement les classes de l'enseignant connecté
        $classes = auth()->user()->classes;
        return view('reservations.create', compact('classes'));
    }

    public function getDatesForClasse(Request $request)
    {
        $classe = Classe::find($request->class_id);
        if(!$classe){
            return response()->json([]);
        }

        $dates = DateExam::where('niveau_id', $classe->niveau_id)->get();

        // Filtrer les dates déjà réservées pour cette classe
        $dates_disponibles = $dates->filter(function($date) use ($classe){
            return $date->reservations()->where('classe_id', $classe->id)->count() == 0;
        });

        return response()->json($dates_disponibles->values());
    }



    public function store(Request $request)
    {

        
       

        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'date_exam_id' => 'required|exists:dates_exams,id',
        ]);

        Reservation::create([
            'user_id' => auth()->id(),
            'classe_id' => $request->classe_id,
            'date_exam_id' => $request->date_exam_id,
        ]);

        return redirect()->back()->with('success','تم حجز الامتحان بنجاح');
    }

    public function destroy(Reservation $reservation)
    {
        // Vérifie que l'utilisateur est propriétaire de la réservation
        if($reservation->user_id != auth()->id()){
            abort(403);
        }

        $reservation->delete();

        return redirect()->back()->with('success','تم إلغاء الحجز بنجاح');
    }


    public function exportExcel()
    {
        return Excel::download(new ReservationsExport, 'reservations.xlsx');
    }


    

    public function exportPDF()
    {
        $reservations = Reservation::with(['user','classe','dateExam'])->get();

        $html = view('admin.reservations.pdf', compact('reservations'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'directionality' => 'rtl',
            'default_font' => 'amiri'
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('reservations.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="reservations.pdf"');
    }


    // ===================== POUR FUTUR DEVELOPPEUR ========================

    

    public function exportSchemaPDF()
    {
        $html = view('admin.schema_pdf')->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'DejaVu Sans'
        ]);

        $mpdf->WriteHTML($html);

        return $mpdf->Output('schema_base_lphl_db.pdf', 'D');
    }

    



    
}
