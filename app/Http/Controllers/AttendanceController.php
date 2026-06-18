<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return response()->json(
            Attendance::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'class_name' => 'required|string|max:255',
            'hadir' => 'required|integer|min:0',
            'izin' => 'required|integer|min:0',
            'sakit' => 'required|integer|min:0',
            'alpa' => 'required|integer|min:0',
            'pct' => 'required|integer|min:0|max:100',
            'detail' => 'nullable|array',
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'tanggal' => $data['tanggal'],
                'class_name' => $data['class_name'],
            ],
            $data
        );

        return response()->json($attendance);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return response()->json([
            'message' => 'Absensi berhasil dihapus'
        ]);
    }

    public function update(Request $request, Attendance $attendance)
{
    $validated = $request->validate([
        'tanggal' => 'required|date',
        'class_name' => 'required|string',
        'hadir' => 'required|integer',
        'izin' => 'required|integer',
        'sakit' => 'required|integer',
        'alpa' => 'required|integer',
        'pct' => 'required|integer',
        'detail' => 'nullable|array',
    ]);

    $attendance->update($validated);

    return response()->json($attendance);
}
}