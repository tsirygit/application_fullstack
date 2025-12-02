<?php

namespace App\Http\Controllers\Api\Auth;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\EmailVerification;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\RegisterResource;


class RegisterController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:5|max:10',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:5|max:10',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // try {

        //     $url = URL::temporarySignedRoute('verify-email', now()->addMinute(15), ['email' => $user->email]);

        //     Mail::to($user->email)->send(new EmailVerification($user, $url));
            
        // } catch (Exception $e) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Email could not be sent: ' . $e->getMessage(),
        //     ], 500);
        // }

        return response()->json([
            'success' => true,
            'user' => new RegisterResource($user),
        ]);
    }
}
