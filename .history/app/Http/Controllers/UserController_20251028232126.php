<?php

namespace App\Http\Controllers;


use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index() {
        if (request()->ajax()) {
            return User::where('email', request()->email)->first();
        }

        if (request()->is('*profile')) {
            return view('public.profile', [
                'user' => Auth::user()
            ]);
        }
        else {
            return view('admin.user.index', [
                'users' => User::where('role', 'User')->get()
            ]);
        }
    }

    public function login(User $user) {
        Auth::loginUsingId($user->id);

        return redirect('/');
    }


    public function store() {
        if (request()->ajax()) {
            $validate = Validator::make(request()->all(), [
                'email' => ['required', Rule::unique('users', 'email')],
                'password' => ['required', 'confirmed']
            ]);

            if ($validate->fails()) {
                return response()->json([
                    'error' => $validate->errors()->toArray()
                ]);
            }

            $attributes = $this->validateUser(new User());

            $attributes['role'] = 'User';

            $user = User::create($attributes);

            Auth::loginUsingId($user->id);

            return response()->json([
                'success' => 'Registered successfully!'
            ]);
        }
    }



    public function update(Request $request) {
        $attributes = $this->validateUser(Auth::user());

        // Handle image upload if a file is provided
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('user', 'public');
            $attributes['image'] = $imagePath; // Set the new image path in attributes
        }

        Auth::user()->update($attributes);
        return back()->with('success-center', 'Profile updated successfully');
    }


    protected function validateUser(User $user): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'max:20'],
            'role' => ['nullable'],
            'password' => ['sometimes', 'required', 'confirmed'],
            'image' => ['nullable', 'image','mimes:jpeg,png,jpg,gif', 'max:2048'], // Validate the image file
        ]);
    }


    // This is normal registration function without ajax
    // public function store(Request $request)
    // {
    //     // Validate the incoming request data
    //     $validator = Validator::make($request->all(), [
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'email', 'unique:users,email'],
    //         'phone' => ['required', 'string', 'max:15'], // Updated validation rule
    //         'password' => ['required', 'confirmed', 'min:3'], // Ensure password is at least 8 characters
    //     ]);

    //     // Check if validation fails
    //     if ($validator->fails()) {
    //         return redirect()->back()->withErrors($validator)->withInput();
    //     }

    //     // Create the user
    //     $user = User::create([
    //         'name' => $request->input('name'),
    //         'email' => $request->input('email'),
    //         'phone' => $request->input('phone'),
    //         'password' => bcrypt($request->input('password')), // Hash the password
    //         'role' => 'User', // Set the default role
    //     ]);

    //     // Log the user in
    //     Auth::login($user);

    //     // Redirect to a specific route after successful registration
    //     return redirect('/'); // Adjust the route as needed
    // }


}
