<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DateExam extends Model
{
    use HasFactory;

    

    protected $table = 'dates_exams'; // <-- le nom exact de la table
    
    protected $fillable = ['date_exam', 'niveau_id'];

    public function niveau() {
    return $this->belongsTo(Niveau::class);
    }

    public function reservations() {
        return $this->hasMany(Reservation::class, 'date_exam_id');
    }

    public function niveaux()
    {
        return $this->belongsToMany(Niveau::class, 'date_exam_niveau');
    }


}
