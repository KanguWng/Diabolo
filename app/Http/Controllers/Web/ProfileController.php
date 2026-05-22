<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('pages.userProfile', compact('user'));
    }

    public function show2($id)
{
    $user = User::with([
        'posts.images',
        'posts.comments',
        'posts.likes',
        'products.images',
        'jobs',
    ])->findOrFail($id);

    $authUser = auth()->user();

    return view('pages.profile-show', compact('user', 'authUser'));
}
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validación común para todos los usuarios
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Validar role solo si el usuario es admin
        if (auth()->user()->role === 'admin') {
            $request->validate([
                'role' => 'required|in:user,business,admin',
            ]);
            $user->role = $request->input('role');
        }

        // Manejo de foto de perfil
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
        }

        // Actualizar otros campos
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->description = $request->input('description');

        $user->save();

        return redirect()->route('myprofile.show', $user->id)
                        ->with('success', 'Perfil actualizado correctamente');
    }
}
