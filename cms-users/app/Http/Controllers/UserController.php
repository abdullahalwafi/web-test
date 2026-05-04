<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index');
    }

    public function data(Request $request): JsonResponse
    {
        $columns = ['email', 'name', 'profile_image', 'id'];
        $length = (int) $request->input('length', 10);
        $start = (int) $request->input('start', 0);
        $search = $request->input('search.value');
        $orderColumnIndex = (int) $request->input('order.0.column', 0);
        $orderColumn = $columns[$orderColumnIndex] ?? 'email';
        $orderDirection = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';

        $query = User::query();
        $recordsTotal = (clone $query)->count();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $users = $query
            ->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $users->map(fn (User $user) => [
                'email' => e($user->email),
                'name' => e($user->name),
                'image' => $this->renderImage($user),
                'action' => $this->renderAction($user),
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'profile_image' => $this->storeImage($request),
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan.',
            'user' => $user,
        ], 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'profile_image_url' => $user->profile_image_url,
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate($this->rules($user), $this->messages());

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        if ($request->hasFile('profile_image')) {
            $this->deleteImage($user);
            $data['profile_image'] = $this->storeImage($request);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User berhasil diubah.',
            'user' => $user->fresh(),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'User yang sedang login tidak bisa dihapus.',
            ], 422);
        }

        $this->deleteImage($user);
        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'profile_image' => ['nullable', 'image', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan user lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'profile_image.image' => 'File harus berupa gambar.',
            'profile_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('profile_image')) {
            return null;
        }

        return $request->file('profile_image')->store('profile-images', 'public');
    }

    private function deleteImage(User $user): void
    {
        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }
    }

    private function renderImage(User $user): string
    {
        $src = $user->profile_image_url ?: asset('img/undraw_profile.svg');

        return '<img src="'.e($src).'" alt="Image profile" width="200" height="200" class="img-thumbnail" style="object-fit: cover;">';
    }

    private function renderAction(User $user): string
    {
        return '<div class="btn-group" role="group">'
            .'<button type="button" class="btn btn-sm btn-warning btn-edit-user" data-id="'.$user->id.'">'
            .'<i class="fas fa-edit"></i> Edit</button>'
            .'<button type="button" class="btn btn-sm btn-danger btn-delete-user" data-id="'.$user->id.'">'
            .'<i class="fas fa-trash"></i> Hapus</button>'
            .'</div>';
    }
}
