<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use App\Services\AuthService;
class AuthController extends Controller
{
    protected AuthService $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            $request->email,
            $request->password
        );
        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials. Please check your email and password.',
            ], 401);
        }
        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token'   => $result['token'],
            'user'    => [
                'id'    => $result['user']->id,
                'name'  => $result['user']->name,
                'email' => $result['user']->email,
            ],
        ]);
    }
    public function logout(): JsonResponse
    {
        $this->authService->logout();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}
