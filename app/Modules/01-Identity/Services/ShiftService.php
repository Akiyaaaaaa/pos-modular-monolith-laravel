<?php

namespace App\Modules\Identity\Services;

use App\Modules\Identity\Repositories\IdentityRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Exceptions\PosException;
use App\Modules\Identity\Models\AuthUser;

class ShiftService
{
    protected $repository;

    public function __construct(IdentityRepository $repository)
    {
        $this->repository = $repository;
    }

    public function openShift(AuthUser $user, string $outletId, float $startingCash)
    {
        if (!$this->repository->userHasAccessToOutlet($user->id, $outletId)) {
            throw new PosException(403, '01', '03', __('messages.unauthorized_outlet'));
        }
        $activeShift = $this->repository->getActiveShift($user->id, $outletId);
        if ($activeShift) {
            throw new PosException(400, '01', '04', __('messages.shift_already_open'));
        }

        $shiftId = (string) Str::ulid();

        DB::table('pos_shifts')->insert([
            'id' => $shiftId,
            'outlet_id' => $outletId,
            'user_id' => $user->id,
            'starting_cash' => $startingCash,
            'status' => 'open',
            'opened_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return DB::table('pos_shifts')->where('id', $shiftId)->first();
    }

    public function closeShift(AuthUser $user, string $outletId, float $actualCashAmount)
    {
        $activeShift = $this->repository->getActiveShift($user->id, $outletId);
        
        if (!$activeShift) {
            throw new PosException(404, '01', '05', __('messages.no_active_shift'));
        }

        $systemExpectedCash = $activeShift->starting_cash + 0; 

        DB::table('pos_shifts')->where('id', $activeShift->id)->update([
            'status' => 'closed',
            'closed_at' => Carbon::now(),
            'actual_cash' => $actualCashAmount,
            'expected_cash' => $systemExpectedCash,
            'updated_at' => Carbon::now(),
        ]);

        event(new \App\Modules\Identity\Events\ShiftClosed(
            $activeShift->id,
            $outletId,
            $systemExpectedCash,
            $actualCashAmount
        ));

        return DB::table('pos_shifts')->where('id', $activeShift->id)->first();
    }
}
