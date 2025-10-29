<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
class AuthController extends Controller
{
    public function index()
    {
        return view('admin.login', [
            //url path catched by the browser will be inserted as a role variable and send into admin.login page
            'role' => request()->path()
        ]);
    }

    public function create(Request $request)
    {
        $attributes = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($request->ajax()) {
            if (!Auth::attempt($attributes, $request->remember)) {
                Auth::logout();
                return response()->json(['error' => 'Invalid email or password.'], 401);
            }

            session()->regenerate();

            return response()->json(['success' => 'Successfully logged in.'], 200);
        }

        if (!Auth::attempt($attributes, $request->remember)) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.'
            ]);
        }

        session()->regenerate();

        if ( Auth::user()->role == 'Admin')
        return redirect('/admin/dashboard')->with('success', 'Successfully login');
    elseif (Auth::user()->role == 'User')
          return redirect('/')->with('success', 'Successfully login');
    elseif (Auth::user()->role == 'Staff' || Auth::user()->role == 'Manager')
        return redirect('/staff/dashboard')->with('success', 'Successfully login');
    }

    public function update()
    {
        $user = User::where('reset_token', request()->token)->first();

        $user->password = bcrypt(request()->input('password'));
        $user->reset_token = NULL;

        $user->save();


        return back()->with('reset-success', '');
    }

    public function reset()
    {
        if (request()->is('*forgot-password*')) {

            $user = User::where('email', request()->input('email'))->first();

            if ($user) {
                $resetToken = uniqid();
                $user->reset_token = $resetToken;
                $user->save();

                $user->notify(new ResetPassword($user));

                return 1;
            }

            return 0;
        } else {
            $user = User::where('reset_token', request()->token)->first();

            return view('public.reset', [
                'user' => $user
            ]);
        }
    }

    public function destroy()
    {
        $path =  Auth::user()->role == 'Admin' ? 'admin' : strtolower(Auth::user()->role);


        Auth::logout();

        if (request()->is('*admin*') )
            return redirect('/' . $path);
        elseif(request()->is('*manager*') || request()->is('*staff*'))
            return redirect('/staff' );
        else
            return redirect('/');
    }
}
