<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index() {
        return view('admin.administrator.index',[
            'admins' => User::where('id', '!=', Auth::user()->id)->where('role', '!=','User')->where('role', '!=','Manager')->where('role', '!=','Staff')->get()
        ]);
    }

    public function create() {
        return view('admin.administrator.create');
    }

    public function store() {
        $attributes = $this->validateAdmin(new User());
        User::create($attributes);

        return redirect('/admin/administrator')->with('success', 'Successfully register admin');
    }
    public function show() {
        return view('admin.profile', [
            'user' => Auth::user(),
            'path' => Auth::user()->role == 'Manager' || Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
        ]);
    }

    public function editProfile() {
        return view('admin.profile-edit', [
            'user' => Auth::user(),
            'path' => Auth::user()->role == 'Manager' || Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
        ]);
    }

    public function updateProfile(Request $request) {
        $user = Auth::user();
        
        $attributes = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'max:20'],
            'image' => ['nullable', 'image', 'max:2048'] // 2MB max
        ]);

        // Handle image upload if present
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image && \Storage::disk('public')->exists($user->image)) {
                \Storage::disk('public')->delete($user->image);
            }
            
            $imagePath = $request->file('image')->store('profile', 'public');
            $attributes['image'] = $imagePath;
        }

        $user->update($attributes);

        $path = $user->role == 'Manager' || $user->role == 'Staff' ? 'staff' : strtolower($user->role);
        
        return redirect("/{$path}/profile")->with('success', 'Profile updated successfully');
    }

    public function edit(User $admin) {
        if (request()->is('*password*')) {
            return view('admin.password', [
                'path' => Auth::user()->role == 'Manager' || Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
            ]);
        }
        else {
            return view('admin.administrator.edit', [
                'admin' => $admin
            ]);
        }
    }

    public function update(User $admin) {
        App::setLocale('en');
        if (request()->is('*password*')) {
            $attributes = $this->validatePassword(Auth::user());
            Auth::user()->update($attributes);
            return back()->with('success', 'Successfully update new password');
        }
        else {
            $attributes = $this->validateAdmin($admin);
            $admin->update($attributes);
            return back()->with('success', 'Successfully update admin');
        }
    }

    public function destroy(User $admin)
    {
        $admin->delete();

        return back()->with('success', 'Successfully delete admin');
    }

    protected function validateAdmin(User $admin): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'phone' => ['required', 'max:20'],
            'role' => ['required'],
            'password' => ['sometimes', 'required', 'confirmed', 'min:3', 'max:255']
        ]);
    }

    protected function validatePassword(User $admin): array
    {
        return request()->validate([
            'password' => ['required', 'confirmed', 'min:3', 'max:255']
        ]);
    }
}
