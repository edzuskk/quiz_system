<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required','string'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate using the `name` field instead of email
        if (Auth::attempt(['name' => $credentials['name'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'name' => 'The provided credentials do not match our records.',
        ])->onlyInput('name');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:users,name'],
            'password' => ['required','min:6'],
        ]);

        // Generate a unique placeholder email because the users table requires a unique email.
        $generatedEmail = Str::slug($data['name']) . '.' . time() . '@local';

        // Make the first user an admin
        $isFirstUser = User::count() === 0;
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $generatedEmail,
            'password' => Hash::make($data['password']),
            'is_admin' => $isFirstUser, // First user will be admin
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboard()
    {
        // Get all tests with their highest scores
        $testHighScores = \App\Models\Test::all()->map(function($test) {
            // Get top 5 unique users with highest scores for each test
            $test->topScores = \App\Models\TestAttempt::where('test_id', $test->id)
                ->select('user_id', 'test_id', 'score', 'completed_at')
                ->with('user')
                ->orderBy('score', 'desc')
                ->get()
                ->unique('user_id')
                ->take(5);
            return $test;
        });

        // Get user's personal best scores
        $userBestScores = \App\Models\TestAttempt::where('user_id', auth()->id())
            ->select('test_id', 'score')
            ->with('test')
            ->whereIn('id', function($query) {
                $query->select(\DB::raw('MAX(id)'))
                    ->from('test_attempts')
                    ->where('user_id', auth()->id())
                    ->groupBy('test_id');
            })
            ->get();

        return view('dashboard', compact('testHighScores', 'userBestScores'));
    }
}
