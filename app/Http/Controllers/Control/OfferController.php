<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOffer;

class OfferController extends Controller
{
    public function index(Request $request)
    {
      $offers = JobOffer::all();

      return view('control.work', compact('offers'));
    }
    public function create()
    {
      return view('control.create.createWork');
    }
    public function destroy($id)
    {
      $jobs = JobOffer::findOrFail($id);

      $jobs->delete();

      return redirect()->route('admin.work.index')->with('success', 'Oferta de Trabajo eliminado correctamente.');
    }
    public function show($id)
    {
      $job = JobOffer::findOrFail($id);
      return view('control.show.showWork', compact('job'));
    }
    public function edit($id)
    {
      $job = JobOffer::findOrFail($id);
      return view('control.edit.editWork', compact('job'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'formation'   => 'nullable|string|max:255',
            'abilities'   => 'nullable|string',
            'salary'      => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        JobOffer::create([
            'title'       => $request->title,
            'location'    => $request->location,
            'formation'   => $request->formation,
            'abilities'   => $request->abilities,
            'salary'      => $request->salary,
            'description' => $request->description,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('admin.work.index')->with('success', 'Oferta de trabajo creada correctamente.');
    }

    public function update(Request $request, $id)
    {
        $jobOffer = JobOffer::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'formation'   => 'nullable|string|max:255',
            'abilities'   => 'nullable|string',
            'salary'      => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $jobOffer->update([
            'title'       => $request->title,
            'location'    => $request->location,
            'formation'   => $request->formation,
            'abilities'   => $request->abilities,
            'salary'      => $request->salary,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.work.index')->with('success', 'Oferta de trabajo actualizada correctamente.');
    }
}
