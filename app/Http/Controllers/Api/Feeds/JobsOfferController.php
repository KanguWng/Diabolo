<?php

namespace App\Http\Controllers\Api\Feeds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\User;
use App\Models\OfferInscription;
class JobsOfferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
{
    $jobs = JobOffer::with('user:id,username,profile_photo')->get();

    $jobs->transform(function ($job) {
        if ($job->user) {
            $job->user->profile_photo_url = $job->user->profile_photo
                ? asset('storage/' . $job->user->profile_photo)
                : asset('storage/default.jpg');
        }

        return $job;
    });

    return response()->json($jobs);
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $user->role !== 'business') {
            return response()->json('Unauthorized', 403);
        }
        $job = $user->jobs()->create([
            'formation' => $request->formation, 
            'title' => $request->title,
            'description' => $request->description,
            'abilities' => $request->abilities,
            'salary' => $request->salary,
            'location' => $request->location, 
        ]);
        return response()->json('Job Offer created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
{
    $job = JobOffer::with('user:id,username,profile_photo')->findOrFail($id);

    if ($job->user) {
        $job->user->profile_photo_url = $job->user->profile_photo
            ? asset('storage/' . $job->user->profile_photo)
            : asset('storage/default.jpg');
    }

    return response()->json($job);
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
        $user = auth()->user();
        if ($user->role !== 'admin' && $user->role !== 'business' && $user->id !== JobOffer::findOrFail($id)->user_id) {
            return response()->json('Unauthorized', 403);
        }
        $jobs = JobOffer::findOrFail($id);
        $jobs->update($request->all());
        return response()->json('Job offer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $user->role !== 'business' && $user->id !== JobOffer::findOrFail($id)->user_id) {
            return response()->json('Unauthorized', 403);
        }
        $jobs = JobOffer::findOrFail($id);
        $jobs->delete();
        return response()->json('Job offer deleted successfully');
    }
   public function myOffers(Request $request)
{
    $jobs = JobOffer::with('user:id,username,profile_photo')
        ->where('user_id', $request->user()->id)
        ->get();

    $jobs->transform(function ($job) {
        if ($job->user) {
            $job->user->profile_photo_url = $job->user->profile_photo
                ? asset('storage/' . $job->user->profile_photo)
                : asset('storage/default.jpg');
        }

        return $job;
    });

    return response()->json($jobs);
}

    


}
