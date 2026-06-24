<?php

namespace App\Modules\Identity\Repositories;

use Illuminate\Support\Facades\DB;
use App\Modules\Identity\Models\AuthUser;

class IdentityRepository
{
    public function findUserByEmail(string $email): ?AuthUser
    {
        return AuthUser::where('email', $email)->first();
    }

    public function userHasAccessToOutlet(string $userId, string $outletId): bool
    {
        return DB::table('auth_user_outlets')
            ->where('user_id', $userId)
            ->where('outlet_id', $outletId)
            ->exists();
    }

    public function getActiveShift(string $userId, string $outletId)
    {
        return DB::table('pos_shifts')
            ->where('user_id', $userId)
            ->where('outlet_id', $outletId)
            ->where('status', 'open')
            ->first();
    }
}
