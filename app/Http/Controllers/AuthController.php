<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Registro de usuario
     */
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'email' => 'required|string|email|max:100|unique:usuarios',
                'password' => 'required|string|min:6',
                'rol' => 'sometimes|string|max:20'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 400);
            }

            Log::info('Intentando registrar usuario:', ['nombre' => $request->nombre, 'email' => $request->email]);

            // Crear nuevo usuario
            $usuario = Usuario::create([
                'nombre' => $request->nombre,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => $request->rol ?? 'user'
            ]);

            // Crear token
            $token = $usuario->createToken('auth_token')->plainTextToken;

            Log::info('Usuario registrado exitosamente:', ['email' => $usuario->email]);

            return response()->json([
                'user' => [
                    'id' => $usuario->id,
                    'nombre' => $usuario->nombre,
                    'email' => $usuario->email,
                    'rol' => $usuario->rol
                ],
                'token' => $token
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error en register:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Login de usuario
     */
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 400);
            }

            Log::info('Intentando login para:', ['email' => $request->email]);

            // Verificar si el usuario existe
            $usuario = Usuario::where('email', $request->email)->first();

            if (!$usuario) {
                Log::warn('Usuario no encontrado:', ['email' => $request->email]);
                return response()->json(['error' => 'El usuario con este email no existe. Por favor, regístrese.'], 404);
            }

            // Verificar contraseña
            if (!Hash::check($request->password, $usuario->password)) {
                Log::warn('Contraseña incorrecta para:', ['email' => $request->email]);
                return response()->json(['error' => 'Email o contraseña incorrectos'], 400);
            }

            // Crear token
            $token = $usuario->createToken('auth_token')->plainTextToken;

            Log::info('Login exitoso para:', ['email' => $request->email]);

            return response()->json([
                'user' => [
                    'id' => $usuario->id,
                    'nombre' => $usuario->nombre,
                    'email' => $usuario->email,
                    'rol' => $usuario->rol
                ],
                'token' => $token
            ]);

        } catch (\Exception $e) {
            Log::error('Error en login:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener perfil de usuario autenticado
     */
    public function getProfile(Request $request)
    {
        try {
            $usuario = $request->user();
            
            if (!$usuario) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            return response()->json([
                'id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'email' => $usuario->email,
                'rol' => $usuario->rol
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            
            return response()->json(['message' => 'Sesión cerrada correctamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
