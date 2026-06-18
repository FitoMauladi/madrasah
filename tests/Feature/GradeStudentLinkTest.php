<?php

use App\Models\Grade;
use App\Models\Student;
use App\Models\User;

use function Pest\Laravel\actingAs;

function admin(): User
{
    return User::create([
        'name' => 'Admin', 'username' => 'admin_test',
        'email' => 'admin_test@x.test', 'password' => bcrypt('secret'), 'role' => 'admin',
    ]);
}

function makeStudent(string $name): Student
{
    $u = User::create([
        'name' => $name, 'username' => 'u_' . uniqid(),
        'email' => uniqid() . '@x.test', 'password' => bcrypt('secret'), 'role' => 'siswa',
    ]);
    return Student::create([
        'user_id' => $u->id, 'name' => $name, 'gender' => 'L',
        'class_name' => '1A', 'status' => 'Aktif',
    ]);
}

it('menyimpan grade dengan student_id dari payload', function () {
    $student = makeStudent('Budi');

    actingAs(admin())->postJson('/grades', [
        'student_id'   => $student->id,
        'student_name' => 'Budi',
        'class_name'   => '1A',
    ])->assertCreated();

    expect(Grade::first()->student_id)->toBe($student->id);
});

it('memilih id yang tepat saat ada dua siswa bernama sama', function () {
    makeStudent('Budi');
    $budi2 = makeStudent('Budi'); // nama kembar

    actingAs(admin())->postJson('/grades', [
        'student_id'   => $budi2->id, // dipilih dari dropdown -> id spesifik
        'student_name' => 'Budi',
        'class_name'   => '1A',
    ])->assertCreated();

    expect(Grade::first()->student_id)->toBe($budi2->id);
});

it('fallback resolve via nama bila student_id tidak dikirim', function () {
    $student = makeStudent('Siti');

    actingAs(admin())->postJson('/grades', [
        'student_name' => 'Siti',
        'class_name'   => '1A',
    ])->assertCreated();

    expect(Grade::first()->student_id)->toBe($student->id);
});

it('raport tetap kebaca lewat id setelah nama siswa diganti', function () {
    $student = makeStudent('Andi');
    actingAs(admin())->postJson('/grades', [
        'student_id' => $student->id, 'student_name' => 'Andi', 'class_name' => '1A',
    ])->assertCreated();

    // Admin ganti nama siswa
    $student->update(['name' => 'Andi Pratama']);

    // Dashboard siswa membaca by id -> harus tetap dapat
    $found = Grade::where('student_id', $student->id)->get();
    expect($found)->toHaveCount(1);
});
