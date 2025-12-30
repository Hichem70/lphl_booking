<?php
namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TeachersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new User([
            'nom'      => $row['nom'],
            'prenom'   => $row['prenom'],
            'email'    => $row['email'],
            'matricule' => $row['matricule'],
            'matiere_id' => $row['matiere_id'],
            'role'     => 'teacher',
            'password' => Hash::make($row['password']), // 🔐 Hash ici
        ]);
    }
}
