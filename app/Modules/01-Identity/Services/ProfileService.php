<?php

namespace App\Modules\Identity\Services;

use App\Exceptions\PosException;
use App\Modules\Identity\Events\UserPhotoUpdated;
use App\Modules\Identity\Models\AuthUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function updatePassword(AuthUser $user, array $data)
    {
        if (!Hash::check($data['current_password'], $user->password)) {
            throw new PosException(400, '01', '10', 'Current password does not match.');
        }

        $user->password = Hash::make($data['new_password']);
        $user->force_change_credentials = false;
        $user->save();

        return true;
    }

    public function updatePin(AuthUser $user, array $data)
    {
        if (!Hash::check($data['current_pin'], $user->pos_pin)) {
            throw new PosException(400, '01', '11', 'Current PIN does not match.');
        }

        $user->pos_pin = Hash::make($data['new_pin']);
        $user->force_change_credentials = false;
        $user->save();

        return true;
    }

    public function updatePhoto(AuthUser $user, $photoFile)
    {
        if (!$user->employee_id) {
            throw new PosException(400, '01', '12', 'User does not have an associated employee profile.');
        }

        $path = $photoFile->store('photos', 'public');
        
        $photoUrl = Storage::url($path);

        event(new UserPhotoUpdated($user->employee_id, $photoUrl));

        return $photoUrl;
    }
}
