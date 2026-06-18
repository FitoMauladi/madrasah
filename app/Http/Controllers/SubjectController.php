<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(
            Subject::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:50|unique:subjects,kode',
            'name' => 'required|string|max:255',
            'kelompok' => 'nullable|string|max:255',
        ]);

        return response()->json(Subject::create($data));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:50|unique:subjects,kode,' . $subject->id,
            'name' => 'required|string|max:255',
            'kelompok' => 'nullable|string|max:255',
        ]);

        $subject->update($data);

        return response()->json($subject);
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return response()->json(['message' => 'Mata pelajaran dihapus']);
    }
}