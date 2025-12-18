<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Registration Page
    public function registerView() {
        return view('register');
    }

    // Save Registration Data
    public function registerStore(Request $request) {

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:registrations',
            'email' => 'required|email|unique:registrations',
            'password' => 'required|min:4',
            'phone' => 'required'
        ]);

        Registration::create([
            'name'=>$request->name,
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=>$request->password,
            'phone'=>$request->phone
        ]);

        return redirect('/login')->with('success','Registration Successful! Please Login.');
    }






// Login Page
    public function loginView() {
        return view('login');
    }

    // Login Check
    public function loginCheck(Request $request) {

        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = Registration::where('username',$request->username)
                ->where('password',$request->password)
                ->first();

        if($user){
            // Set session for logged-in user
            session(['user' => $user]);
            return redirect('/index');
        } else {
            return back()->with('error','Invalid username or password');
        }
    }

    // Logout Method (New Addition)
    public function logout() {
        session()->forget('user'); // Clear the user session
        return redirect('/index')->with('success', 'Logged out successfully!');
    }
}


