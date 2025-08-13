<?php

namespace App\Http\Controllers\userSite;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class FunctionController extends Controller
{
 

    // Handle login
   public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    // Include "remember" parameter
    if (Auth::attempt(
        $request->only('email', 'password'),
        $request->filled('remember')
    )) {
        $request->session()->regenerate();
        return redirect()->intended('/index'); // Change redirect as needed
    }

    return back()->withErrors(['email' => 'Invalid email or password.']);
}

    // Show register view


    // Handle register
    public function register(Request $request)
    {
        $request->validate([
            'in_game_name'  => 'required|string|max:255|unique:users,in_game_name',
            'in_game_uid' => 'required|numeric|unique:users,in_game_uid',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6|confirmed',
        ]);

     $user = User::create([
    'in_game_name'  => $request->in_game_name,
    'in_game_uid'   => $request->in_game_uid,
    'email'         => $request->email,
    'password'      => Hash::make($request->password), // ✅ Manually hash
]);
        Auth::login($user);
        return redirect('/'); // After registration
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}