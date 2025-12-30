<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\DeletionRequest;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'email',
        'password',
        'role',
        'matiere_id',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function classes() {
        return $this->belongsToMany(Classe::class);
    }

    public function reservations() {
        return $this->hasMany(Reservation::class);
    }

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'matiere_user');
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function isAdmin() {
        
        return $this->role === 'admin';
    }

    

    public function deletionRequests()
    {
        return $this->hasMany(DeletionRequest::class, 'teacher_id');
    }




}
