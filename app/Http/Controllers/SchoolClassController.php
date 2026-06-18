<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        return response()->json(
            SchoolClass::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'session' => 'required',
            'rombel' => 'required',
            'wali_kelas' => 'nullable|string',
        ]);

        $validated['name'] =
            $validated['session'] . ' ' . $validated['rombel'];

        $kelas = SchoolClass::create($validated);

        return response()->json($kelas, 201);
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'session' => 'required',
            'rombel' => 'required',
            'wali_kelas' => 'nullable|string',
        ]);

        $validated['name'] =
            $validated['session'] . ' ' . $validated['rombel'];

        $schoolClass->update($validated);

        return response()->json($schoolClass);
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();

        return response()->json([
            'message' => 'deleted'
        ]);
    }
}