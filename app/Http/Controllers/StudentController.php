<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(
            Student::with('user')->latest()->get()->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nomor_induk' => $student->nomor_induk,
                    'gender' => $student->gender,
                    'class_name' => $student->class_name,
                    'phone' => $student->phone,
                    'address' => $student->address,
                    'status' => $student->status,
                    'email' => $student->user->email ?? '',
                    'username' => $student->user->username ?? '',
                ];
            })
        );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'nomor_induk' => 'nullable|string|max:50|unique:students,nomor_induk',
            'gender'      => 'required|string',
            'class_name'  => 'nullable|string',
            'address'     => 'nullable|string',
            'phone'       => 'nullable|string',
            'status'      => 'nullable|string',

            'email'      => 'required|email|unique:users,email',
            'username'   => 'required|string|unique:users,username',
            'password'   => 'required|string|min:6',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role'     => 'siswa',
            ]);

            $student = Student::create([
                'user_id'     => $user->id,
                'name'        => $validated['name'],
                'nomor_induk' => $validated['nomor_induk'] ?? null,
                'gender'      => $validated['gender'],
                'class_name' => $validated['class_name'] ?? null,
                'address'    => $validated['address'] ?? null,
                'phone'      => $validated['phone'] ?? null,
                'status'     => $validated['status'] ?? 'Aktif',
            ]);

            return response()->json($student, 201);
        });
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'nomor_induk' => 'nullable|string|max:50|unique:students,nomor_induk,' . $student->id,
            'gender'      => 'required|string',
            'class_name'  => 'nullable|string',
            'address'     => 'nullable|string',
            'phone'       => 'nullable|string',
            'status'      => 'nullable|string',

            'email'    => 'required|email|unique:users,email,' . $student->user_id,
            'username' => 'required|string|unique:users,username,' . $student->user_id,
            'password' => 'nullable|string|min:6',
        ]);

        return DB::transaction(function () use ($validated, $student) {
            // Sinkronkan akun login (User) yang tertaut
            if ($student->user) {
                $userData = [
                    'name'     => $validated['name'],
                    'email'    => $validated['email'],
                    'username' => $validated['username'],
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $student->user->update($userData);
            }

            $student->update([
                'name'        => $validated['name'],
                'nomor_induk' => $validated['nomor_induk'] ?? null,
                'gender'      => $validated['gender'],
                'class_name' => $validated['class_name'] ?? null,
                'address'    => $validated['address'] ?? null,
                'phone'      => $validated['phone'] ?? null,
                'status'     => $validated['status'] ?? 'Aktif',
            ]);

            return response()->json($student);
        });
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user?->delete(); // hapus akun login agar tidak jadi akun yatim
        });

        return response()->json(['message' => 'deleted']);
    }
}
