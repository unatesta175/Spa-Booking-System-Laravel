<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Order;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::where('role', 'Staff')
            ->with(['bank', 'referral'])
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.staff.index', [
            'staffs' => $staffs
        ]);
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store()
    {
        $attributes = $this->validateStaff(new User());

        // Handle image upload
        if (request()->hasFile('image')) {
            $attributes['image'] = request()->file('image')->store('staff', 'public');
        }

        // Set role to Staff
        $attributes['role'] = 'Staff';

        // Create new staff user
        $staff = User::create($attributes);

        // Create referral and bank records
        Referral::create(['user_id' => $staff->id, 'code' => $attributes['referral']]);
        Bank::create(['user_id' => $staff->id, 'bank_name' => $attributes['bank_name'], 'account' => $attributes['account']]);

        return redirect('/admin/staff')->with('success', 'Successfully created staff');
    }

    public function show(User $staff)
    {
        return view('admin.staff.show', [
            'orders' => Order::where('referral_id', $staff->referral->id)->orWhere('user_id', $staff->id)->get()
        ]);
    }

    public function edit(User $staff)
    {
        return view('admin.staff.edit', [
            'staff' => $staff
        ]);
    }

    public function update(User $staff)
    {
        $attributes = $this->validateStaff($staff);

        if (request()->hasFile('image')) {
            $attributes['image'] = request()->file('image')->store('staff', 'public');
        }

        $staff->update(Arr::only($attributes, ['name', 'email', 'phone', 'role', 'image']));
        Referral::where('user_id', $staff->id)->update(['code' => $attributes['referral']]);
        Bank::where('user_id', $staff->id)->update(['bank_name' => $attributes['bank_name'], 'account' => $attributes['account']]);

        return back()->with('success', 'Successfully update staff');
    }

    public function destroy(User $staff)
    {
        // Check if staff has appointments
        if ($staff->appointments()->exists()) {
            return back()->with('error', 'Cannot delete staff with existing appointments');
        }

        // Delete profile image if exists
        if ($staff->image && Storage::disk('public')->exists($staff->image)) {
            Storage::disk('public')->delete($staff->image);
        }

        // Delete related records
        Referral::where('user_id', $staff->id)->delete();
        Bank::where('user_id', $staff->id)->delete();

        // Actually delete the staff user
        $staff->delete();

        return back()->with('success', 'Successfully deleted staff');
    }

    protected function validateStaff(User $staff): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone' => ['required', 'max:20'],
            'password' => [$staff->exists ? 'sometimes' : 'required', 'confirmed', 'min:3'],
            'referral' => ['required', Rule::unique('referrals', 'code')->ignore($staff->id, 'user_id')],
            'bank_name' => ['required'],
            'account' => ['required'],
            'image' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'] // max 2MB
        ]);
    }
}
