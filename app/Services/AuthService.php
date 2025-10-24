<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Mail\CustomResetPasswordMail;
use App\Models\User;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    protected $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function register(UserDTO $user)
    {
        $user = $this->userRepo->create($user);

        $user->sendEmailVerificationNotification();

        return $user;
    }

    public function login(array $credentials)
    {
        if (! $token = auth()->attempt($credentials)) {
            return response()->json("fail");
        }

        return response()->json([
            'token' => $token,
            'status' => 200
        ]);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Successfully logged out.',
            'status' => 200
        ]);
    }

    public function refresh()
    {
        try {
            $newToken = JWTAuth::parseToken()->refresh();
            return response()->json([
                'token' => $newToken
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
    }

    public function changePassword(string $newPassword)
    {
        $hashedNewPassword = Hash::make($newPassword);
        $result = auth()->user()->update(['password' => $hashedNewPassword]);

        return response()->json([
            'result' => $result,
            'message' => 'Successfully changed password.',
        ]);
    }

    public function sendResetPasswordEmail(string $email)
    {
        $user = User::where('email', $email)->first();
        if (! $user)
        {
            return response()->json([
                'message' => 'SSSSS',
            ]);
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'email' => $email,
                'token' => $token,
                'created_at' => now()
            ]
        );

        // Tạo URL reset password cho frontend
        $resetUrl = env('APP_URL') . "/api/reset-password?token={$token}&email={$user->email}";

        // Gửi email (hoặc trả về link để test)
        Mail::to($user->email)->send(new CustomResetPasswordMail($resetUrl));

        return response()->json([
            'message' => 'Sent successfully. Check your email',
        ]);

    }

    public function resetPassword(array $data)
    {
        $token = DB::table('password_reset_tokens')->where('email', $data['email'])->where('token', $data['token'])->first();

        if (! $token)
        {
            return response()->json(['message' => 'Token is invalid']);
        }

        $expiresAt = Carbon::parse($token->created_at)->addMinutes(60);
        if (now() > $expiresAt)
        {
            return response()->json(['message' => 'Token is expired']);
        }

        $result = User::where('email', $data['email'])->update(['password' => Hash::make($data['password'])]);
        DB::table('password_reset_tokens')->where('email', $data['email'])->where('token', $data['token'])->delete();

        return response()->json([
            'result' => $result,
            'message' => 'Successfully changed password.',
        ]);
    }
}
