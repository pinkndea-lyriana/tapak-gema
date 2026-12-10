<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'meeting_number' => 'required|integer|min:1|max:50',
            'title' => 'required|string|max:150',
            'key_points' => 'required|array|min:1|max:3',
            'key_points.*' => 'nullable|string|max:255',
            'understanding_level' => 'required|in:paham,lumayan,review',
            'has_task' => 'nullable|boolean',
            'task_title' => 'required_if:has_task,1|nullable|string|max:150',
            'due_date' => 'nullable|date',
        ]);

        /** @var User $user */
        $user = auth()->user();

        // Pastikan mata kuliah benar-benar milik user yang sedang login (cegah IDOR)
        $course = $user->courses()->findOrFail($validated['course_id']);

        // Saring poin inti agar kotak input yang dikosongkan tidak ikut tersimpan
        $cleanPoints = array_values(array_filter($validated['key_points'], function ($point) {
            return !empty(trim($point));
        }));

        if (empty($cleanPoints)) {
            return back()
                ->withErrors(['key_points' => 'Isi minimal 1 poin inti materi ya!'])
                ->withInput();
        }

        $hasTask = $request->boolean('has_task');

        // 1. Simpan catatan ke tabel notes
        $note = $course->notes()->create([
            'user_id' => $user->id,
            'meeting_number' => $validated['meeting_number'],
            'title' => $validated['title'],
            'key_points' => $cleanPoints,
            'understanding_level' => $validated['understanding_level'],
            'has_task' => $hasTask,
        ]);

        // 2. Jika toggle tugas aktif, otomatis buat pengingat di tabel tasks
        if ($hasTask && !empty($validated['task_title'])) {
            $note->task()->create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'title' => $validated['task_title'],
                'due_date' => $validated['due_date'] ?? null,
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Catatan pertemuan berhasil disimpan!');
    }
}
