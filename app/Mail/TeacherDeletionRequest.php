<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class TeacherDeletionRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $teacher;

    public function __construct(User $teacher)
    {
        $this->teacher = $teacher;
    }

    public function build()
    {
        return $this->subject('طلب حذف حساب المعلم')
                    ->view('emails.teacherDeletionRequest');
    }
}
