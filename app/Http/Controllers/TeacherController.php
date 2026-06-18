<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        return response()->json(
            Teacher::with('user')->latest()->get()->map(function ($teacher) {
                return [
                    'id' => $teacher->id,
                    'name' => $teacher->name,
                    'nomor_induk' => $teacher->nomor_induk,
                    'gender' => $teacher->gender,
                    'mapel' => $teacher->mapel,
                    'phone' => $teacher->phone,
                    'address' => $teacher->address,
                    'status' => $teacher->status,
                    'email' => $teacher->user->email ?? '',
                    'username' => $teacher->user->username ?? '',
                ];
            })
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nomor_induk' => 'nullable|string|max:50|unique:teachers,nomor_induk',
            'gender' => 'required|string',
            'mapel' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'nullable|string',

            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role' => 'guru',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'nomor_induk' => $validated['nomor_induk'] ?? null,
                'gender' => $validated['gender'],
                'mapel' => $validated['mapel'] ?? null,
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'status' => $validated['status'] ?? 'Aktif',
            ]);

            return response()->json($teacher, 201);
        });
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nomor_induk' => 'nullable|string|max:50|unique:teachers,nomor_induk,' . $teacher->id,
            'gender' => 'required|string',
            'mapel' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'nullable|string',

            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'username' => 'required|string|unique:users,username,' . $teacher->user_id,
            'password' => 'nullable|string|min:6',
        ]);

        return DB::transaction(function () use ($validated, $teacher) {
            if ($teacher->user) {
                $userData = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'username' => $validated['username'],
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $teacher->user->update($userData);
            }

            $teacher->update([
                'name' => $validated['name'],
                'nomor_induk' => $validated['nomor_induk'] ?? null,
                'gender' => $validated['gender'],
                'mapel' => $validated['mapel'] ?? null,
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'status' => $validated['status'] ?? 'Aktif',
            ]);

            return response()->json($teacher);
        });
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();
            $user?->delete(); // hapus akun login agar tidak jadi akun yatim
        });

        return response()->json(['message' => 'deleted']);
    }
}