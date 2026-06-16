<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales no son correctas.'],
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($data);

        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current' => 'required',
            'new'     => 'required|min:6',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current, $user->password)) {
            return response()->json(['message' => 'La contraseña actual es incorrecta.'], 422);
        }

        $user->update(['password' => Hash::make($request->new)]);

        return response()->json(['message' => 'Contraseña actualizada correctamente.']);
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');
        if (strlen($q) < 2) return response()->json([]);

        $students = \App\Models\Student::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(5)->get(['id','name','code'])
            ->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'subtitle' => $s->code, 'type' => 'Estudiante', 'route' => '/students/' . $s->id]);

        $teachers = \App\Models\Teacher::where('name', 'like', "%{$q}%")
            ->orWhere('subject', 'like', "%{$q}%")
            ->limit(5)->get(['id','name','subject'])
            ->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'subtitle' => $t->subject, 'type' => 'Docente', 'route' => '/teachers']);

        $courses = \App\Models\Course::where('name', 'like', "%{$q}%")
            ->orWhere('code', 'like', "%{$q}%")
            ->limit(5)->get(['id','name','code'])
            ->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'subtitle' => $c->code, 'type' => 'Curso', 'route' => '/courses']);

        return response()->json([
            ...$students->toArray(),
            ...$teachers->toArray(),
            ...$courses->toArray(),
        ]);
    }
}
