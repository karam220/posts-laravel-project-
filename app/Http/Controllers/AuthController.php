<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;


class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register (Request $request)
    {
       $data = $request->validate([

        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],

       ]);
       $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
    
       $user = User::create($data);

       session(['user_id' => $user->id]);
       $request->session()->regenerate();

       return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }


    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request){

        $cred = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $cred['email'])->first();

        if(!$user || !password_verify($cred['password'], $user->password)){
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
        session(['user_id' => $user->id]);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));


    }

    public function logout(Request $request){
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form')->with('success', 'Logged out successfully');
    }
   
    public function dashboard(){
       
        $user = User::find(session('user_id'));
        return view('dashboard', compact('user'));
    }

}
