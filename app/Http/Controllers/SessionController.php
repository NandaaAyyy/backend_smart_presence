<?php

// App\Http\Controllers\SessionController.php
use App\Models\CourseSession;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        // Mendapatkan semua sesi yang aktif
        $sessions = CourseSession::where('is_active', true)->get();
        return response()->json($sessions);
    }
}