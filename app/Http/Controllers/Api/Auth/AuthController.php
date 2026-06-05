<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService)
    { }

    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'nullable|string|in:participante,admin',
        ]);

        $result = $this->authService->register($request->all());

        return response()->json([
            'message' => 'Usuario registrado exitosamente',
            'user'    => $result['user'],
            'token'   => $result['token'],
        ], 201);
    }

    // funcion nos permite iniciar sesion y obtener un token de autenticacion

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $result = $this->authService->login($request->only('email', 'password'));
        // si las credenciales son invalidas, se devuelve un error 401
        if (!$result) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }
        return response()->json([
            'message' => 'Usuario autenticado exitosamente',
            'user'    => $result['user'],
            'token'   => $result['token'],
        ]);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json(['message' => 'Usuario cerrado sesión exitosamente']);
    }

    public function refresh(): JsonResponse
    {
        $result = $this->authService->refresh();

        return response()->json([
            'message' => 'Token refrescado exitosamente',
            'token'   => $result['token'],
        ]);
    }

    public function me (): JsonResponse
    {

        return response()->json([
            'user' => $this->authService->me()]);
    }
}
