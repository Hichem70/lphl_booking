<?php

namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;


class ReservationsExport implements FromCollection
{
    public function collection()
    {
        return Reservation::with(['user','classe','dateExam'])->get()->map(function($r){
            return [
                'المدرس' => $r->user->nom . ' ' . $r->user->prenom,
                'القسم' => $r->classe->nom,
                'التاريخ' => $r->dateExam->date_exam,
            ];
        });
    }
}
