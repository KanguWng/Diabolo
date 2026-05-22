<?php

namespace App\Http\Controllers\Api\Feeds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OfferInscription;

class OfferInscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    $inscriptions = OfferInscription::with([
        'user:id,username,profile_photo',
        'offer.user:id,username,profile_photo'
    ])->get();

    $inscriptions->transform(function ($inscription) {
        $this->addProfilePhotoUrl($inscription->user);

        if ($inscription->offer) {
            $this->addProfilePhotoUrl($inscription->offer->user);
        }

        return $inscription;
    });

    return response()->json($inscriptions);
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
        'job_id' => 'required|exists:job_offers,id',
        ]);

        $exists = OfferInscription::where('user_id', auth()->id())
            ->where('job_id', $request->job_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Ya estás inscrito en esta oferta'
            ], 400);
        }

        $inscription = OfferInscription::create([
            'user_id' => auth()->id(),
            'job_id' => $request->job_id,
            'state' => 'pending',
        ]);

        return response()->json($inscription, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
{
    $inscription = OfferInscription::with([
        'user:id,username,profile_photo',
        'offer.user:id,username,profile_photo'
    ])->findOrFail($id);

    $this->addProfilePhotoUrl($inscription->user);

    if ($inscription->offer) {
        $this->addProfilePhotoUrl($inscription->offer->user);
    }

    return response()->json($inscription);
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
        'state' => 'required|in:pending,accepted,rejected',
        ]);

        $inscription = OfferInscription::with('offer')->findOrFail($id);

        if (auth()->id() !== $inscription->offer->user_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $inscription->update([
            'state' => $request->state
        ]);

        return response()->json([
            'message' => 'Estado actualizado correctamente',
            'data' => $inscription
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $inscription = OfferInscription::findOrFail($id);

        if ($inscription->user_id !== auth()->id()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $inscription->delete();

        return response()->json(['message' => 'Inscripción eliminada correctamente']);
    }


    private function addProfilePhotoUrl($user)
{
    if (!$user) {
        return null;
    }

    $user->profile_photo_url = $user->profile_photo
        ? asset('storage/' . $user->profile_photo)
        : asset('storage/default.jpg');

    return $user;
}

}
