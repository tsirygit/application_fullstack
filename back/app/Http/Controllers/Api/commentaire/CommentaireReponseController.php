<?php

namespace App\Http\Controllers\Api\commentaire;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use App\Models\CommentaireReponses;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\CommentaireResource;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Resources\CommentaireReponsesResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentaireReponseController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    
        $commentaireId = $request->query('commentaire_id');

        $commentaire = CommentaireReponses::where('commentaire_id', $commentaireId)->with('user')->get();
        
        if ($commentaire->isEmpty()) {
            return response()->json([
                'message' => 'No commentaire available in this publication'
            ], 404);
        }

        return CommentaireReponsesResource::collection($commentaire);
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
            'commentaire_id' => 'required|exists:commentaires,id',
            'commentaire_reponses' => 'required|string',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $commentaire_reponses = CommentaireReponses::create([
            'user_id' => $user->id,
            'commentaire_id' => $request->commentaire_id,
            'commentaire_reponses' => $request->commentaire_reponses,
        ]);

        return response()->json([
            'message' => 'Your  has been replies the comment  successfully',
            'data' => new CommentaireReponsesResource($commentaire_reponses),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $commentaire = CommentaireReponses::findOrFail($id);

        if (!$commentaire) {
            return response()->json(['message' => 'no commentaire avaible'], 404);
        }

        return new CommentaireReponsesResource($commentaire);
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
        $commentaire = CommentaireReponses::findOrFail($id);

        $request->validate([
            'commentaire_reponses' => 'required|string',
        ]);

        if (!$commentaire) {
            return response()->json([
                'message' => 'Commentaire not found',
            ], 404);
        }

        try {
            $this->authorize('delete', $commentaire);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to delete this publication'], 403);
        }
        
        $commentaire->update([
            'commentaire_reponses' => $request->commentaire_reponses,
        ]);

        return response()->json([
            'message' => 'The commentaire has been updated successfully',
            'data' => new CommentaireReponsesResource($commentaire),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $commentaire = CommentaireReponses::findOrFail($id);

        if (!$commentaire) {
            return response()->json([
                'message' => 'Commentaire not found',
            ], 404);
        }

        try {
            $this->authorize('delete', $commentaire);
        } catch (AuthorizationException $e) {
            return response()->json(['message' => 'You are not authorized to delete this publication'], 403);
        }
        
        $commentaire->delete();

        return response()->json([
            'message' => 'The commentaire has been deleted successfully',
        ], 200);
    }
}
