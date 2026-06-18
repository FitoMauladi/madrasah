<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        return response()->json(Schedule::orderByRaw("FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hari'       => 'required|string|max:10',
            'jam_mulai'  => 'required|string|max:5',
            'jam_selesai'=> 'required|string|max:5',
            'mapel'      => 'required|string|max:255',
            'kelas'      => 'required|string|max:255',
            'guru'       => 'nullable|string|max:255',
            'ruang'      => 'nullable|string|max:255',
        ]);

        return response()->json(Schedule::create($data), 201);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return response()->json(['message' => 'Jadwal berhasil dihapus']);
    }
}
