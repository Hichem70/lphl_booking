<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeletionRequest;
use Illuminate\Http\Request;
use App\Models\User;

class DeletionRequestController extends Controller
{
    public function index()
    {
        $requests = DeletionRequest::with('teacher')->latest()->get();
        return view('admin.deletion_requests.index', compact('requests'));
    }

    

    public function destroy(DeletionRequest $deletionRequest)
    {
        $teacher = $deletionRequest->teacher;

        // 1️⃣ Supprimer l’enseignant
        $teacher->delete();

        // 2️⃣ Supprimer la demande
        $deletionRequest->delete();

        return redirect()
            ->route('admin.deletionRequests.index')
            ->with('success', 'تم حذف حساب الأستاذ بنجاح');
    }

}
