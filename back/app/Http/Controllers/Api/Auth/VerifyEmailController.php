<?php

namespace App\Http\Controllers\Api\Auth;

use Illuminate\Http\Request;
use App\Mail\EmailVerification;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class VerifyEmailController extends Controller
{
    public function SendEmail()
    {
        $user = auth()->user();

        $url = URL::TemporarySignedRoute('verify-email', now()->addMinute(15), ['email' => $user->email]);

        Mail::to($user)->send(new EmailVerification($user->email, $url));

        return response()->json([
            'message' => 'email verification link sent on your email',
        ]);
    }

    public function verify(Request $request)
    {
        if ($request->user()) {
            if (!$request->user()->email_verified_at) {
                $request->user()->forceFill([
                    'email_verified_at' => now()
                ])->save();
            }
            return response()->json([
                'message' => 'email verified',
            ]);
        }
        return response()->json([
            'message' => 'User not authenticated',
        ], 401);
    }
}
