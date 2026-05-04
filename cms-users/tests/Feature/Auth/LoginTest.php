<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('halaman users diarahkan ke login jika belum autentikasi', function () {
    $this->get('/users')->assertRedirect('/login');
});

test('user bisa login menggunakan ajax', function () {
    $user = User::factory()->create([
        'email' => 'mahasiswa@sttnf.ac.id',
        'password' => Hash::make('rahasia123'),
    ]);

    $this->postJson(route('login.process'), [
        'email' => 'mahasiswa@sttnf.ac.id',
        'password' => 'rahasia123',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Login berhasil.')
        ->assertJsonPath('redirect', route('users.index'));

    $this->assertAuthenticatedAs($user);
});

test('login gagal jika password salah', function () {
    User::factory()->create([
        'email' => 'mahasiswa@sttnf.ac.id',
        'password' => Hash::make('rahasia123'),
    ]);

    $this->postJson(route('login.process'), [
        'email' => 'mahasiswa@sttnf.ac.id',
        'password' => 'password-salah',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('email');

    $this->assertGuest();
});
