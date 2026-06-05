<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService
{
    /**
     * Registrar un nuevo usuario
     */
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'phone'    => $data['phone'] ?? null,
            'role'     => $data['role'] ?? 'participante ,admin',
        ]);

        $token = JWTAuth::fromUser($user);

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Iniciar sesión
     */
    public function login(array $credentials): array|false
    {
        if (!$token = auth()->attempt($credentials)) {
            return false;
        }

        return [
            'user'  => auth()->user(),
            'token' => $token,
        ];
    }

    /**
     * Cerrar sesión
     */
    public function logout(): void
    {
        auth()->logout();
    }

    /**
     * Refrescar token
     */
    public function refresh(): array
    {
        $token = auth()->refresh();

        return [
            'user'  => auth()->user(),
            'token' => $token,
        ];
    }

    /**
     * Usuario autenticado actual
     */
    public function me(): User
    {
        return auth()->user();
    }
}
