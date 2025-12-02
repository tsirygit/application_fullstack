<?php

namespace App\Http\Controllers\Api\publication;

use App\Events\publication\PublicationEvent;
use App\Models\Publication;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\PublicationResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PublicationController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publications = Publication::all();

        if ($publications->isEmpty()) {
            return response()->json([
                'message' => 'No publications available in this data'
            ], 404);
        }

        return PublicationResource::collection($publications);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'publication' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }



        $publication = Publication::create([
            'user_id' => $user->id,
            'publication' => $request->publication,
        ]);

        event(new PublicationEvent($publication));

        return response()->json([
            'message' => 'your publication create successfully',
            'data' => new PublicationResource($publication),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $publications = Publication::with('commentaires')->findOrFail($id);

        if (!$publications) {
            return response()->json(['message' => 'Publication not found'], 404);
        }

        return new PublicationResource($publications);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'publication' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $publication = Publication::findOrFail($id);

        if (!$publication) {
            return response()->json([
                'message' => 'Publication not found',
            ], 404);
        }

        try {
            $this->authorize('update', $publication);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to update this publication'], 403);
        }

        $publication->update([
            'publication' => $request->publication,
        ]);


        return response()->json([
            'message' => 'The post has been updated successfully',
            'data' => new PublicationResource($publication),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $publication = Publication::findOrFail($id);

        if (!$publication) {
            return response()->json([
                'message' => 'Publication not found',
            ], 404);
        }

        try {
            $this->authorize('delete', $publication);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to delete this publication'], 403);
        }
        // Delete the publication
        $publication->delete();

        return response()->json([
            'message' => 'The post has been deleted successfully',
        ], 200);
    }
}
