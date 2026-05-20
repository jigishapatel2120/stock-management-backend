<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Attempt to authenticate a user and return token and user on success.
     * Returns false on failure.
     *
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function login(string $email, string $password)
    {
        $user = User::where('email', $email)->first();
        if (!$user || !Hash::check($password, $user->password)) {
            return false;
        }

        $tokenResult = $user->createToken('API Token');

        // Passport returns accessToken, Sanctum returns plainTextToken — handle both.
        $token = $tokenResult->accessToken ?? $tokenResult->plainTextToken ?? null;

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    /**
     * Logout current authenticated user by revoking/deleting current token.
     *
     * @return void
     */
    public function logout(): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        // Passport: revoke the current access token
        if (method_exists($user, 'token')) {
            $token = $user->token();
            if ($token) {
                $token->revoke();
                return;
            }
        }

        // Sanctum: delete the current access token
        if (method_exists($user, 'currentAccessToken')) {
            $current = $user->currentAccessToken();
            if ($current) {
                $current->delete();
            }
        }
    }
}
