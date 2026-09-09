<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class LoginController extends Controller
{
    // public function login()
    // {
    //     if (Auth::guard('web')->check()) {
    //         return redirect()->route('admin.dashboard');
    //     } else {
    //         return view('backend.login');
    //     }

    // }

    public function login()
    {
        return view('backend.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix',
            'password' => 'required|string',
        ],[
           'email.required' => 'Email Id is required',
           'password.required' => 'Password is required',
          ]);

        $credentials = $request->only('email', 'password');
        $remember_me = $request->has('remember_token') ? true : false;

        if (Auth::attempt($credentials, $remember_me)) {
            // $roles = auth()->user()->role;
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('message', 'You are logged-in Successfully.');
        }
        else{
            return redirect()->route('admin.login')->with(['Input' => $request->only('email','password'), 'message' => 'Credentials do not match our records!']);
        }

    }

    public function logout(Request $request) {
        Session::flush();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('message', 'You are logout Successfully.');
    }
    
    
    
    public function change_password()
    {
       return view('backend.forgot_password');
    }

    
   public function updatePassword(Request $request)
    {
        // dd($request);
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|same:password',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'password.required' => 'New Password is required',
            'password_confirmation.required' => 'Confirm Password is required',
            'password_confirmation.same' => 'Confirm Password must match the New Password',
        ]);

        // A logged-in admin may only change their OWN password. This prevents
        // resetting an arbitrary account by supplying someone else's email.
        $user = Auth::user();
        if (!$user || strtolower(trim($request->email)) !== strtolower($user->email)) {
            return back()
                ->withErrors(['email' => 'The email does not match your account.'])
                ->withInput();
        }

        DB::table('users')->where('id', $user->id)->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return redirect()->route('admin.dashboard')->with("message", "Password changed successfully!");
    }


    // public function dashboard_count()
    // {
    //     $roomCount = DB::table('room_details')
    //                     ->whereNotNull('room_title') 
    //                     ->where('room_title', '!=', '')  
    //                     ->whereNull('deleted_by')  
    //                     ->count();
                        
    //     return view('backend.index', compact('roomCount'));
    // }

   
}
