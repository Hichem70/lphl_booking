<?php

namespace App\Imports;

use App\Models\DateExam;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DatesExamsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $date = $row['date_exam'];

        // Convertir si c'est un nombre Excel
        if (is_numeric($date)) {
            $date = Date::excelToDateTimeObject($date)->format('Y-m-d');
        }

        return new DateExam([
            'niveau_id' => $row['niveau_id'],
            'date_exam' => $date,
        ]);
    }
}
