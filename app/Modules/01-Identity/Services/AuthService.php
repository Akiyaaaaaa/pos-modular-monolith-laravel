<?php

namespace App\Modules\Identity\Services;

use App\Modules\Identity\Repositories\IdentityRepository;
use App\Modules\Identity\Models\AuthUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Exceptions\PosException;

class AuthService
{
    protected $repository;

    public function __construct(IdentityRepository $repository)
    {
        $this->repository = $repository;
    }

    public function loginWithEmail(string $email, string $password)
    {
        $user = $this->repository->findUserByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            throw new PosException(401, '01', '01', __('messages.invalid_credentials'));
        }

        if (!$user->is_active) {
            throw new PosException(403, '01', '02', __('messages.inactive_account'));
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function loginWithPin(string $pin, string $outletId)
    {
        $userIds = DB::table('auth_user_outlets')
            ->where('outlet_id', $outletId)
            ->pluck('user_id');

        $users = AuthUser::whereIn('id', $userIds)->where('is_active', true)->get();

        $matchedUser = null;
        foreach ($users as $user) {
            if (Hash::check($pin, $user->pos_pin)) {
                $matchedUser = $user;
                break;
            }
        }

        if (!$matchedUser) {
            throw new PosException(401, '01', '01', __('messages.invalid_credentials'));
        }

        $token = $matchedUser->createToken('pin-token')->plainTextToken;

        return [
            'user' => $matchedUser,
            'token' => $token,
        ];
    }

    public function logout(AuthUser $user)
    {
        $user->currentAccessToken()->delete();
        return true;
    }
}
