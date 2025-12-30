<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeletionRequest extends Model
{
    protected $fillable = ['teacher_id', 'message'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
