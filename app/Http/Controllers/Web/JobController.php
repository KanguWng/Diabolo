<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\OfferInscription;

class JobController extends Controller
{
    public function update(Request $request, $id)
    {
        $job = JobOffer::findOrFail($id);

        // Verificación de permisos
        if (auth()->user()->id === $job->user_id || auth()->user()->role === 'admin') {

            // Validación
            $request->validate([
                'title' => 'required|string|max:255',
                'formation' => 'required|string|max:255',
                'description' => 'required|string',
                'abilities' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'salary' => 'required|numeric|min:0|max:99999999.99',
            ]);

            // Actualización de todos los campos validados
            $job->update([
                'title' => $request->title,
                'formation' => $request->formation,
                'description' => $request->description,
                'abilities' => $request->abilities,
                'location' => $request->location,
                'salary' => $request->salary,
            ]);

            return redirect()->route('profile')->with('success', 'Job actualizado correctamente');
        }

        return redirect()->route('profile')->with('error', 'No tienes permiso para actualizar este job');
    }

    public function edit($id)
    {
        $job = JobOffer::findOrFail($id);
        return view('pages.editJob', compact('job'));
    }
    public function show($id)
    {
         $job = JobOffer::with('inscriptions.user')->findOrFail($id);
        return view('pages.showJob', compact('job'));
    }
    public function destroy($id)
    {
        $job = JobOffer::findOrFail($id);
        $job->delete();
        return redirect()->route('profile')->with('success', 'Oferta de trabajo eliminado correctamente.');
    }
    public function store(Request $request)
    {
        // Validación de los campos
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'formation' => 'required|string|max:255',
            'description' => 'required|string',
            'abilities' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0|max:99999999.99',
        ]);

        // Crear el job y asignar el usuario autenticado
        $job = JobOffer::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'formation' => $validated['formation'],
            'description' => $validated['description'],
            'abilities' => $validated['abilities'],
            'location' => $validated['location'],
            'salary' => $validated['salary'],
        ]);

        return redirect()->route('profile')->with('success', 'Job creado correctamente');
    }

    public function apply(Request $request, $id)
    {
        $user = auth()->user();

        // Buscar la oferta por id
        $jobOffer = JobOffer::findOrFail($id);

        // Verificar si ya se ha inscrito
        $exists = OfferInscription::where('job_id', $jobOffer->id)
                                ->where('user_id', $user->id)
                                ->exists();

        if ($exists) {
            return back()->with('message', 'Ya estás inscrito en esta oferta.');
        }

        // Crear inscripción
        OfferInscription::create([
            'job_id' => $jobOffer->id,
            'user_id' => $user->id,
            'state' => 'pending',
        ]);

        return back()->with('message', 'Te has inscrito correctamente.');
    }
}
