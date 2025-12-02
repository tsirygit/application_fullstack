<?php

namespace App\Http\Controllers\Api\commentaire;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\CommentaireResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentaireController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $publicationId = $request->query('publication_id');

        $commentaire = Commentaire::where('publication_id', $publicationId)->get();

        if ($commentaire->isEmpty()) {
            return response()->json([
                'message' => 'No commentaire available in this publication'
            ], 404);
        }

        return CommentaireResource::collection($commentaire);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'commentaire' => 'required|string',
            'publication_id' => 'required|exists:publications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $commentaire = Commentaire::create([
            'user_id' => $user->id,
            'publication_id' => $request->publication_id,
            'commentaire' => $request->commentaire,
        ]);

        return response()->json([
            'message' => 'Your comment has been published successfully',
            'data' => new CommentaireResource($commentaire),
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $commentaire = Commentaire::findOrFail($id);

        if (!$commentaire) {
            return response()->json(['message' => 'no commentaire avaible'], 404);
        }

        return new CommentaireResource($commentaire);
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
        $commentaire = Commentaire::findOrFail($id);

        $request->validate([
            'commentaire' => 'required|string',
        ]);

        if (!$commentaire) {
            return response()->json([
                'message' => 'Commentaire not found',
            ], 404);
        }
        try {
            $this->authorize('delete', $commentaire);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to updated this publication'], 403);
        }

        $commentaire->update([
            'commentaire' => $request->commentaire,
        ]);

        return response()->json([
            'message' => 'The commentaire has been updated successfully',
            'data' => new CommentaireResource($commentaire),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $commentaire = Commentaire::findOrFail($id);

        if (!$commentaire) {
            return response()->json([
                'message' => 'Commentaire not found',
            ], 404);
        }

        try {
            $this->authorize('delete', $commentaire);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to delete this comments'], 403);
        }

        $commentaire->delete();

        return response()->json([
            'message' => 'The commentaire has been deleted successfully',
        ], 200);
    }
}
