<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('datatable user memakai server side dan pagination 10 data', function () {
    $admin = User::factory()->create();
    User::factory(12)->create();

    $this->actingAs($admin)
        ->getJson(route('users.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => ''],
            'order' => [
                ['column' => 0, 'dir' => 'asc'],
            ],
        ]))
        ->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('recordsTotal', 13)
        ->assertJsonCount(10, 'data');
});

test('user bisa ditambahkan lewat ajax dengan image profile', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $image = UploadedFile::fake()->image('profile.jpg');

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@sttnf.ac.id',
            'password' => 'password',
            'profile_image' => $image,
        ])
        ->assertCreated()
        ->assertJsonPath('message', 'User berhasil ditambahkan.');

    $user = User::where('email', 'baru@sttnf.ac.id')->first();

    expect($user)->not->toBeNull();
    expect(Hash::check('password', $user->password))->toBeTrue();
    Storage::disk('public')->assertExists($user->profile_image);
});

test('user bisa diubah lewat ajax', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $user = User::factory()->create([
        'profile_image' => 'profile-images/old.jpg',
    ]);
    Storage::disk('public')->put('profile-images/old.jpg', 'old-image');

    $this->actingAs($admin)
        ->post(route('users.update', $user), [
            '_method' => 'PUT',
            'name' => 'Nama Diubah',
            'email' => 'diubah@sttnf.ac.id',
            'password' => 'password-baru',
            'profile_image' => UploadedFile::fake()->image('new-profile.jpg'),
        ])
        ->assertOk()
        ->assertJsonPath('message', 'User berhasil diubah.');

    $user->refresh();

    expect($user->name)->toBe('Nama Diubah');
    expect($user->email)->toBe('diubah@sttnf.ac.id');
    expect(Hash::check('password-baru', $user->password))->toBeTrue();
    Storage::disk('public')->assertMissing('profile-images/old.jpg');
    Storage::disk('public')->assertExists($user->profile_image);
});

test('user bisa dihapus lewat ajax', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $user = User::factory()->create([
        'profile_image' => 'profile-images/delete.jpg',
    ]);
    Storage::disk('public')->put('profile-images/delete.jpg', 'delete-image');

    $this->actingAs($admin)
        ->deleteJson(route('users.destroy', $user))
        ->assertOk()
        ->assertJsonPath('message', 'User berhasil dihapus.');

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
    Storage::disk('public')->assertMissing('profile-images/delete.jpg');
});
