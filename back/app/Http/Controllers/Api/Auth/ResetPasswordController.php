<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordLink;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ResetPasswordController extends Controller
{
    public function ResetLinkSendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:users,email',
        ]);

        $url = route('ResetPassword', ['email' => $request->email]);

        $url = str_replace(env('APP_URL'), env('FRONTEND_URL'), $url);

        Mail::to($request->email)->send(new ResetPasswordLink($url));

        return response()->json([
            'message' => 'Reset password link sent'
        ]);
    }

    public function ResetPassword(Request $request)
    {

        $request->validate([
            'email' => 'required|exists:users,email',
            'password' => 'required|confirmed|min:5'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 400);
        }

        $user->password = Hash::make($request->password);

        $user->save();

        return response()->json([
            'message' => 'Password reset successfully'
        ], 200);
    }
}
