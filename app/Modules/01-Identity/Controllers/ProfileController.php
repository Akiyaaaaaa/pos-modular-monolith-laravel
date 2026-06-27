<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Requests\UpdatePasswordRequest;
use App\Modules\Identity\Requests\UpdatePhotoRequest;
use App\Modules\Identity\Requests\UpdatePinRequest;
use App\Modules\Identity\Services\ProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    use ApiResponse;

    protected ProfileService $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        /** @var \App\Modules\Identity\Models\AuthUser $user */
        $user = Auth::user();
        
        $this->profileService->updatePassword($user, $request->validated());

        return $this->successResponse('Password updated successfully');
    }

    public function updatePin(UpdatePinRequest $request)
    {
        /** @var \App\Modules\Identity\Models\AuthUser $user */
        $user = Auth::user();
        
        $this->profileService->updatePin($user, $request->validated());

        return $this->successResponse('PIN updated successfully');
    }

    public function updatePhoto(UpdatePhotoRequest $request)
    {
        /** @var \App\Modules\Identity\Models\AuthUser $user */
        $user = Auth::user();

        $photoUrl = $this->profileService->updatePhoto($user, $request->file('photo'));

        return $this->successResponse('Photo uploaded successfully', ['photo_url' => $photoUrl]);
    }
}
