<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'lecturer' => 'nullable|string|max:100',
            'total_meetings' => 'required|integer|min:1|max:32',
            'color_tag' => 'required|string|max:20',
        ]);

        /** @var User $user */
        $user = auth()->user();
        $user->courses()->create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Mata kuliah berhasil ditambahkan ke katalog!');
    }
}
