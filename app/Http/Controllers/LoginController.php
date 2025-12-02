<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $this->validate($request, [
            'email'  =>  'required|email',
            'password'  =>  'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            if($user->user_type == 'admin' && $user->status == 'active'){
                return redirect()->intended('/');
            }else{
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }

        }else{
            return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
        }
    }
}
