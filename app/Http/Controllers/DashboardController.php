<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = auth()->user();

        // 1. Ambil katalog matkul + hitung jumlah catatan yang sudah dibuat
        $courses = $user->courses()
            ->withCount('notes')
            ->latest()
            ->get();

        // 2. Ambil 1 catatan paling baru untuk Kartu "Kilas Balik"
        $latestNote = $user->notes()
            ->with('course')
            ->latest()
            ->first();

        // 3. Ambil daftar tugas yang belum selesai (deadline terdekat di atas)
        $tasks = $user->tasks()
            ->with(['course', 'note'])
            ->where('is_completed', false)
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->get();

        return view('dashboard', compact('courses', 'latestNote', 'tasks'));
    }
}
