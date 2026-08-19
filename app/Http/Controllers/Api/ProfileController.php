<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function show(Request $request)
{
    $user = $request->user();

    if ($user->role === 'ustadz') {
        $ustadz = \App\Models\Ustadz::query()
            ->with(['roles:id,slug,name', 'expertises:id,name'])
            ->where('user_id', $user->id)
            ->first();

        if (!$ustadz) {
            return response()->json([
                'success' => false,
                'message' => 'Profil ustadz belum dibuat',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'role' => $user->role,
                    ],
                    'ustadz' => null,
                ],
            ], 404);
        }

        $ustadz->image_url = $ustadz->image
            ? url('files/' . ltrim($ustadz->image, '/'))
            : null;

        $ustadz->roles = $ustadz->roles->map(function ($r) {
            return [
                'id' => $r->id,
                'slug' => $r->slug,
                'name' => $r->name,
                'is_available' => (int) ($r->pivot->is_available ?? 0),
            ];
        });

        $ustadz->expertises = $ustadz->expertises->map(function ($e) {
            return [
                'id' => $e->id,
                'name' => $e->name,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Profile ustadz berhasil diambil',
            'data' => [
                'type' => 'ustadz',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'email_verified_at' => $user->email_verified_at,
                ],
                'ustadz' => $ustadz,
            ],
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Profile berhasil diambil',
        'data' => [
            'type' => $user->role,
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'profile_photo' => $user->profile_photo,
            'profile_photo_url' => $user->profile_photo
                ? asset('storage/' . $user->profile_photo)
                : null,
            'email_verified_at' => $user->email_verified_at,
        ],
    ]);
}

public function update(ProfileUpdateRequest $request)
{
    $user = $request->user();

    if ($user->role === 'ustadz') {
        return $this->updateUstadzProfile($request);
    }

    return $this->updateUserProfile($request);
}

private function updateUserProfile(ProfileUpdateRequest $request)
{
    $user = $request->user();

    $validated = $request->validated();

    if ($request->boolean('remove_profile_photo')) {
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $validated['profile_photo'] = null;
    }

    if ($request->hasFile('profile_photo')) {
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $validated['profile_photo'] = $request->file('profile_photo')
            ->store('profile-photos', 'public');
    }

    $user->fill($validated);

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Profile berhasil diperbarui',
        'data' => [
            'type' => $user->role,
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'profile_photo' => $user->profile_photo,
            'profile_photo_url' => $user->profile_photo
                ? asset('files/' . $user->profile_photo)
                : null,
            'email_verified_at' => $user->email_verified_at,
        ],
    ]);
}

private function updateUstadzProfile(ProfileUpdateRequest $request)
{
    $user = $request->user();

    $ustadz = \App\Models\Ustadz::where('user_id', $user->id)->first();

    if (!$ustadz) {
        return response()->json([
            'success' => false,
            'message' => 'Profil ustadz belum dibuat',
        ], 404);
    }

    $validated = $request->validate([
        // data user
        'name' => ['nullable', 'string', 'max:255'],
        'email' => ['nullable', 'email', 'max:255'],
        'phone' => ['nullable', 'string', 'max:30'],

        // data ustadz
        'title' => ['nullable', 'string', 'max:255'],
        'gender' => ['nullable', 'string', 'max:20'],
        'birth_place' => ['nullable', 'string', 'max:255'],
        'birth_date' => ['nullable', 'date'],
        'contact_number' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string'],
        'village' => ['nullable', 'string', 'max:255'],
        'district' => ['nullable', 'string', 'max:255'],
        'city' => ['nullable', 'string', 'max:255'],
        'main_theme' => ['nullable', 'string', 'max:255'],
        'languages' => ['nullable'],
        'availability' => ['nullable', 'integer'],
        'mosque_reference' => ['nullable', 'string', 'max:255'],
        'admin_note' => ['nullable', 'string'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'remove_image' => ['nullable', 'boolean'],
    ]);

    // update data users
    $userData = collect($validated)
        ->only(['name', 'email', 'phone'])
        ->toArray();

    if (!empty($userData)) {
        $user->fill($userData);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
    }

    // hapus foto ustadz
    if ($request->boolean('remove_image')) {
        if ($ustadz->image) {
            Storage::disk('public')->delete($ustadz->image);
        }

        $validated['image'] = null;
    }

    // upload foto ustadz
    if ($request->hasFile('image')) {
        if ($ustadz->image) {
            Storage::disk('public')->delete($ustadz->image);
        }

        $validated['image'] = $request->file('image')
            ->store('ustadz', 'public');
    }

    // update data ustadz
    $ustadzData = collect($validated)
        ->except([
            'name',
            'email',
            'phone',
            'remove_image',
        ])
        ->toArray();

    // supaya nama dan email ustadz ikut sinkron dari user
    if (isset($validated['name'])) {
        $ustadzData['name'] = $validated['name'];
    }

    if (isset($validated['email'])) {
        $ustadzData['email'] = $validated['email'];
    }

    if (isset($validated['phone'])) {
        $ustadzData['contact_number'] = $validated['phone'];
    }

    $ustadz->update($ustadzData);

    $ustadz = $ustadz->fresh(['roles:id,slug,name', 'expertises:id,name']);

    $ustadz->image_url = $ustadz->image
        ? asset('files/' . $ustadz->image)
        : null;

    return response()->json([
        'success' => true,
        'message' => 'Profile ustadz berhasil diperbarui',
        'data' => [
            'type' => 'ustadz',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'email_verified_at' => $user->email_verified_at,
            ],
            'ustadz' => $ustadz,
        ],
    ]);
}

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['Password salah.'],
            ]);
        }

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->tokens()->delete();

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dihapus',
        ]);
    }
}
