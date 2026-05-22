<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Abilities;
use App\Models\User;


class UserController extends Controller
{

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:255|unique:users,username,' . $user->id,
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'abilities' => 'string|max:255',
            'formation' => 'string|max:255',
            'experience' => 'string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $user->update($request->only(['name', 'username', 'email', 'abilities','formation', 'experience','description']));
        $user->refresh();
        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }

    public function uploadProfilePhoto(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        if($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
            unlink(storage_path('app/public/' . $user->profile_photo));
        }

        $path = $request->file('photo')->store('profile_photo', 'public');


        

        $user->profile_photo = $path;
        $user->save();

        return response()->json([
            'message' => 'Profile photo uploaded successfully',
            'profile_photo_path' => $path,
            'photo_url' => asset('storage/' . $path)
        ]);
    }
    public function uploadBanner(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'banner' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:4096'],
        ]);

        // borrar anterior
        if ($user->banner && file_exists(storage_path('app/public/' . $user->banner))) {
            unlink(storage_path('app/public/' . $user->banner));
        }

        // guardar nuevo
        $path = $request->file('banner')->store('banners', 'public');

        $user->banner = $path;
        $user->save();

        return response()->json([
            'message' => 'Banner uploaded successfully',
            'banner_path' => $path,
            'banner_url' => asset('storage/' . $path)
        ]);
    }

    public function deleteUser(Request $request)
    {
        $user = $request->user();

        if($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
            unlink(storage_path('app/public/' . $user->profile_photo));
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);

    }

    public function updateFormations(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'formations' => ['required', 'array'],
            'formations.*' => ['required', 'string', 'max:255'],
        ]);

        $user->formations()->delete();

        foreach ($validated['formations'] as $formationText) {
            $formationText = trim($formationText);

            if ($formationText === '') {
                continue;
            }

            $user->formations()->create([
                'title' => $formationText,
                'institution' => null,
                'startDate' => null,
                'endDate' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Formaciones actualizadas correctamente',
            'formations' => $user->formations()->get(),
        ]);
    }

    public function updateAbilities(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'abilities' => ['required', 'array'],
            'abilities.*' => ['required', 'string', 'max:255'],
        ]);

        $abilityIds = [];

        foreach ($validated['abilities'] as $abilityText) {
            $abilityText = trim($abilityText);

            if ($abilityText === '') {
                continue;
            }

            $ability = Abilities::firstOrCreate([
                'content' => $abilityText,
            ]);

            $abilityIds[] = $ability->id;
        }

        $user->abilities()->sync($abilityIds);

        return response()->json([
            'success' => true,
            'message' => 'Habilidades actualizadas correctamente',
            'abilities' => $user->abilities()->get(),
        ]);
    }
}
