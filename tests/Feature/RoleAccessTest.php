<?php

use App\Models\User;

function userWithRole(string $role): User
{
    $u = new User(['name' => ucfirst($role), 'role' => $role]);
    $u->id = 1; // cukup untuk auth, tanpa menyentuh database
    return $u;
}

/* ── SISWA tidak boleh masuk area admin/guru ── */

it('blokir siswa membuka dashboard admin', function () {
    $this->actingAs(userWithRole('siswa'))
        ->get('/admin/dashboard')
        ->assertForbidden(); // 403
});

it('blokir siswa menghapus/menambah guru', function () {
    $this->actingAs(userWithRole('siswa'))
        ->post('/teachers', [])
        ->assertForbidden();
});

it('blokir siswa menginput nilai', function () {
    $this->actingAs(userWithRole('siswa'))
        ->post('/grades', [])
        ->assertForbidden();
});

/* ── GURU boleh input nilai, tapi bukan kelola guru ── */

it('blokir guru mengelola data guru', function () {
    $this->actingAs(userWithRole('guru'))
        ->post('/teachers', [])
        ->assertForbidden();
});

it('izinkan guru mengakses endpoint nilai (tidak 403)', function () {
    $status = $this->actingAs(userWithRole('guru'))
        ->post('/grades', [])
        ->status();
    expect($status)->not->toBe(403); // lolos middleware, mentok di validasi
});

/* ── ADMIN tidak diblokir middleware role ── */

it('izinkan admin mengelola guru (tidak 403)', function () {
    $status = $this->actingAs(userWithRole('admin'))
        ->post('/teachers', [])
        ->status();
    expect($status)->not->toBe(403);
});

/* ── Tamu (belum login) tetap diarahkan ke login ── */

it('blokir tamu membuka dashboard admin', function () {
    $this->get('/admin/dashboard')->assertRedirect('/login');
});
