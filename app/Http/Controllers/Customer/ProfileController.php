<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('customer.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$request->user()->id}",
            'phone' => "required|string|unique:users,phone,{$request->user()->id}",
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!empty($validated['password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'رمز عبور فعلی اشتباه است']);
            }
            $user->password = Hash::make($validated['password']);
        }

        unset($validated['current_password'], $validated['password']);
        $user->update($validated);

        return redirect()->route('customer.profile.edit')->with('success', 'پروفایل با موفقیت بروزرسانی شد');
    }
}
