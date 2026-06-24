<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Requests\LoginRequest;
use App\Modules\Identity\Requests\PinLoginRequest;
use App\Modules\Identity\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;

    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $result = $this->authService->loginWithEmail($data['email'], $data['password']);

        return $this->successResponse('Login successful', $result);
    }

    public function pinLogin(PinLoginRequest $request)
    {
        $data = $request->validated();
        $result = $this->authService->loginWithPin($data['pos_pin'], $data['outlet_id']);

        return $this->successResponse('PIN Login successful', $result);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return $this->successResponse('Logout successful');
    }
}
