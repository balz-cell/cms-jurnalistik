<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Resources\UserProfileResource;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function profile(string $username): JsonResponse
    {
        $user = User::where('username', $username)
            ->with('anggotaJurnal')
            ->withCount(['contents', 'comments', 'likes'])
            ->firstOrFail();

        return response()->json([
            'data' => new UserProfileResource($user),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->safe()->except(['avatar', 'current_password', 'password']);

        // Update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle avatar
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->imageUploadService->upload(
                $request->file('avatar'),
                'avatars',
                $user->getOriginal('avatar')
            );
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profil berhasil diupdate.',
            'data' => new UserProfileResource($user->fresh()),
        ]);
    }
}