<?php

namespace App\Imports;

use App\Models\Matiere;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MatiereImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    
    public function model(array $row)
    {
        
        
        return new Matiere([
            'nom' => $row['nom'] ?? null,
            
        ]);
    }
}
