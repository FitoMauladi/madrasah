<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Announcement;
use App\Models\Grade;
use App\Models\Attendance;

Route::get('/', function () {
    return view('welcome', [
        'studentsCount' => Student::count(),
        'teachersCount' => Teacher::count(),
        'classesCount' => SchoolClass::count(),
        'announcementsCount' => Announcement::count(),
        'announcements' => Announcement::latest()->take(6)->get(),
    ]);
})->name('home');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'guru') {
        return redirect()->route('guru.dashboard');
    }

    if (auth()->user()->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        $students = Student::latest()->get();
        $teachers = Teacher::latest()->get();
        $classes = SchoolClass::latest()->get();
        $subjects = Subject::latest()->get();
        $announcements = Announcement::latest()->get();
        $grades = Grade::latest()->get();
        $attendances = Attendance::latest()->get();

        return view('admin.dashboard', [
            'students' => $students,
            'teachers' => $teachers,
            'classes' => $classes,
            'subjects' => $subjects,
            'announcements' => $announcements,
            'grades' => $grades,
            'attendances' => $attendances,

            'totalSiswa' => $students->where('status', 'Aktif')->count(),
            'totalGuru' => $teachers->where('status', 'Aktif')->count(),
            'totalKelas' => $classes->count(),
            'totalMapel' => $subjects->count(),
            'totalPengumuman' => $announcements->count(),
        ]);
    })->middleware('role:admin')->name('admin.dashboard');

    Route::get('/guru/dashboard', function () {
        return view('guru.dashboard');
    })->middleware('role:guru')->name('guru.dashboard');

    Route::get('/siswa/dashboard', function () {
        $student      = Student::where('user_id', auth()->id())->first();
        $grades       = $student
            ? Grade::where('student_id', $student->id)
                ->orWhere(function ($q) use ($student) {
                    // fallback data lama yang belum punya student_id
                    $q->whereNull('student_id')->where('student_name', $student->name);
                })
                ->latest()->get()
            : collect();
        $attendances  = $student ? Attendance::where('class_name', $student->class_name)->latest()->get() : collect();
        $announcements = Announcement::latest()->get();

        return view('siswa.dashboard', compact('student', 'grades', 'attendances', 'announcements'));
    })->middleware('role:siswa')->name('siswa.dashboard');

    /* ──────────────────────────────────────────────
     | Profil — semua peran (admin, guru, siswa)
     ────────────────────────────────────────────── */
    Route::get('/user/profile', [ProfileController::class, 'show'])->name('user.profile.show');
    Route::put('/user/profile', [ProfileController::class, 'updateJson'])->name('user.profile.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* ──────────────────────────────────────────────
     | Admin & Guru — membaca data + input nilai/absensi
     ────────────────────────────────────────────── */
    Route::middleware('role:admin,guru')->group(function () {
        // Data master yang hanya boleh DIBACA guru (mutasi tetap milik admin)
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index');
        Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

        // Nilai / Raport — guru menginput
        Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');

        // Absensi — guru menginput
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::put('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
    });

    /* ──────────────────────────────────────────────
     | Admin saja — manajemen master data
     ────────────────────────────────────────────── */
    Route::middleware('role:admin')->group(function () {
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        Route::post('/classes', [SchoolClassController::class, 'store'])->name('classes.store');
        Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    });
});

require __DIR__ . '/auth.php';
