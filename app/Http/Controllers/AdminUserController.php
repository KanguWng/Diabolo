<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->search);
        $field = in_array($request->field, ['id', 'username', 'role']) ? $request->field : 'id';
        $direction = in_array($request->direction, ['asc', 'desc']) ? $request->direction : 'desc';
    
        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->orderBy($field, $direction)
            ->paginate(10);
    
        if ($request->ajax()) {
            return view('control.partials.users-table', compact('users'))->render();
        }
    
        return view('control.users', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado correctamente');
    }
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('control.show.showUser', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('control.edit.editUser', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,worker,business',
            'description' => 'nullable|string',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        $data = collect($validated)->except('profile_photo')->toArray();

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $path = $request->file('profile_photo')->storeAs('profiles', uniqid() . '.' . $request->file('profile_photo')->extension(), 'public');

            $data['profile_photo'] = $path;
        }

        $user->update($data);

        return redirect()->route('admin.users.edit', $user)->with('success', 'Usuario actualizado correctamente');
    }
    public function create()
    {
        return view('control.create.createUser');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,worker,business',
            'description' => 'nullable|string',
            'password' => 'required|string|min:6',
        ]);
        $data = $validated;
        // password obligatorio para crear usuario
        $data['password'] = bcrypt($validated['password']);

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario creado correctamente');
    }
}