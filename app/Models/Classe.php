<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = [
        
        'nom',
        'niveau_id',
        
    ];

    public function niveau() {
    return $this->belongsTo(Niveau::class);
    }

    public function teachers() {
        return $this->belongsToMany(User::class);
    }

    


    public function reservations() {
        return $this->hasMany(Reservation::class);
    }

    public function matieres()
{
    return $this->belongsToMany(Matiere::class, 'class_matiere');
}


}
