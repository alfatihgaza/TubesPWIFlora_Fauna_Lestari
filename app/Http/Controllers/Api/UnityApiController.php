<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StoryProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UnityApiController extends Controller
{
    // POST /api/unity/login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.',
            ], 401);
        }

        // Buat token Sanctum untuk autentikasi Unity
        $token = $user->createToken('unity-ar-client')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Unity berhasil!',
            'token'   => $token,
            'user'    => [
                'id'       => $user->id,
                'name'     => $user->name,
                'username' => $user->username,
            ],
        ], 200);
    }

    // POST /api/unity/register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email'    => strtolower($validated['username']) . '@florafauna.local',
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('unity-ar-client')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil! Akun siap digunakan di Unity & Web.',
            'token'   => $token,
            'user'    => [
                'id'       => $user->id,
                'name'     => $user->name,
                'username' => $user->username,
            ],
        ], 201);
    }

    // POST /api/unity/result (Dipanggil di Scene Result setelah Story & Kuis selesai)
    public function storeResult(Request $request)
    {
        $validated = $request->validate([
            'story_slug'      => 'required|string|max:100',
            'story_title'     => 'required|string|max:150',
            'quiz_score'      => 'required|integer|min:0',
            'correct_answers' => 'required|integer|min:0',
            'total_questions' => 'required|integer|min:1',
        ]);

        // Ambil user dari Bearer Token Sanctum, atau fallback lewat username jika dikirim
        $user = $request->user();
        if (!$user && $request->filled('username')) {
            $user = User::where('username', $request->username)->first();
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Token atau user tidak valid.',
            ], 401);
        }

        $existing = StoryProgress::where('user_id', $user->id)
            ->where('story_slug', $validated['story_slug'])
            ->first();

        if ($existing) {
            // Simpan skor tertinggi jika user mengulang kuis
            $existing->update([
                'story_title'     => $validated['story_title'],
                'is_completed'    => true,
                'quiz_score'      => max($existing->quiz_score, $validated['quiz_score']),
                'correct_answers' => max($existing->correct_answers, $validated['correct_answers']),
                'total_questions' => $validated['total_questions'],
            ]);
            $progress = $existing;
        } else {
            $progress = StoryProgress::create([
                'user_id'         => $user->id,
                'story_slug'      => $validated['story_slug'],
                'story_title'     => $validated['story_title'],
                'is_completed'    => true,
                'quiz_score'      => $validated['quiz_score'],
                'correct_answers' => $validated['correct_answers'],
                'total_questions' => $validated['total_questions'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Hasil story dan poin kuis berhasil disimpan!',
            'data'    => $progress,
        ], 200);
    }

    // GET /api/unity/progress (Opsional: jika Unity ingin menarik daftar progres user)
    public function getUserProgress(Request $request)
    {
        $user = $request->user();
        $progress = StoryProgress::where('user_id', $user->id)->get();

        return response()->json([
            'success'     => true,
            'total_score' => $progress->sum('quiz_score'),
            'completed'   => $progress->count(),
            'data'        => $progress,
        ], 200);
    }
}