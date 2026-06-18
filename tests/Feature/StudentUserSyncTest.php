<?php

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

use function Pest\Laravel\actingAs;

function syncAdmin(): User
{
    return User::create([
        'name' => 'Admin', 'username' => 'admin_sync',
        'email' => 'admin_sync@x.test', 'password' => bcrypt('secret'), 'role' => 'admin',
    ]);
}

function siswaWithAccount(string $name = 'Budi'): Student
{
    $u = User::create([
        'name' => $name, 'username' => 'budi', 'email' => 'budi@x.test',
        'password' => bcrypt('lama123'), 'role' => 'siswa',
    ]);
    return Student::create([
        'user_id' => $u->id, 'name' => $name, 'gender' => 'L',
        'class_name' => '1A', 'status' => 'Aktif',
    ]);
}

it('update siswa ikut memperbarui akun User', function () {
    $student = siswaWithAccount();

    actingAs(syncAdmin())->putJson("/students/{$student->id}", [
        'name' => 'Budi Santoso', 'gender' => 'L', 'class_name' => '2B',
        'email' => 'budi.baru@x.test', 'username' => 'budi_baru',
    ])->assertOk();

    $user = User::find($student->user_id);
    expect($user->name)->toBe('Budi Santoso')
        ->and($user->email)->toBe('budi.baru@x.test')
        ->and($user->username)->toBe('budi_baru');
});

it('update siswa dengan password baru mengganti password User', function () {
    $student = siswaWithAccount();

    actingAs(syncAdmin())->putJson("/students/{$student->id}", [
        'name' => 'Budi', 'gender' => 'L',
        'email' => 'budi@x.test', 'username' => 'budi', 'password' => 'baru12345',
    ])->assertOk();

    $user = User::find($student->user_id);
    expect(Hash::check('baru12345', $user->password))->toBeTrue();
});

it('hapus siswa ikut menghapus akun User (tidak yatim)', function () {
    $student = siswaWithAccount();
    $userId = $student->user_id;

    actingAs(syncAdmin())->deleteJson("/students/{$student->id}")->assertOk();

    expect(Student::find($student->id))->toBeNull()
        ->and(User::find($userId))->toBeNull();
});

it('hapus guru ikut menghapus akun User', function () {
    $u = User::create([
        'name' => 'Pak Guru', 'username' => 'guru1', 'email' => 'guru1@x.test',
        'password' => bcrypt('secret'), 'role' => 'guru',
    ]);
    $teacher = Teacher::create([
        'user_id' => $u->id, 'name' => 'Pak Guru', 'gender' => 'L', 'status' => 'Aktif',
    ]);

    actingAs(syncAdmin())->deleteJson("/teachers/{$teacher->id}")->assertOk();

    expect(Teacher::find($teacher->id))->toBeNull()
        ->and(User::find($u->id))->toBeNull();
});
