<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['student_id'] = $this->resolveStudentId($data);

        return response()->json(Grade::create($data), 201);
    }

    public function update(Request $request, Grade $grade)
    {
        $data = $this->validateData($request);
        $data['student_id'] = $this->resolveStudentId($data);

        $grade->update($data);

        return response()->json($grade);
    }

    public function index()
    {
        return response()->json(Grade::latest()->get());
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return response()->json(['message' => 'Raport berhasil dihapus']);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'student_id'    => 'nullable|integer|exists:students,id',
            'student_name'  => 'required|string|max:255',
            'class_name'    => 'nullable|string|max:255',
            'tahun_ajaran'  => 'nullable|string|max:20',
            'bidang_studi'  => 'nullable|array',
            'hafalan_surat' => 'nullable|array',
            'rekap'         => 'nullable|array',
        ]);
    }

    /**
     * Tentukan student_id: utamakan id yang dikirim frontend; kalau tidak ada,
     * cocokkan berdasarkan nama (kompatibel dengan data lama).
     */
    private function resolveStudentId(array $data): ?int
    {
        if (! empty($data['student_id'])) {
            return (int) $data['student_id'];
        }

        return Student::where('name', $data['student_name'])->value('id');
    }
}
