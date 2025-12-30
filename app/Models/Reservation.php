<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        
        'user_id',
        'classe_id',
        'date_exam_id',
        
        
    ];

    public function user() {
    return $this->belongsTo(User::class);
    }

    public function classe() {
        return $this->belongsTo(Classe::class);
    }

    public function dateExam() {
        return $this->belongsTo(DateExam::class);
    }

}
