<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;
    
    protected $fillable = [
        
        'nom',
        
    ];

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'class_matiere');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'matiere_user');
    }

    public function teachers()
    {
        return $this->hasMany(User::class);
    }


}
