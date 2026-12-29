<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show() { return view('auth'); }

    // User name decides the panel: Role = Admin -> admin panel, otherwise user panel
    public function login(Request $r)
    {
        $data = $r->validate(['username' => 'required|string|max:10', 'password' => 'required|string|max:20']);
        if (!Auth::attempt($data, $r->boolean('remember'))) {
            return back()->withInput($r->only('username'))
                ->withErrors(['login' => 'User name or password is incorrect.']);
        }
        $r->session()->regenerate();
        return redirect()->route('home');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'username' => 'required|alpha_dash|min:3|max:10|unique:users,username',
            'email'    => 'required|email|max:15|unique:users,email',
            'password' => 'required|min:6|max:20',
        ]);
        $user = User::create($data + ['role' => 'User']);
        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
