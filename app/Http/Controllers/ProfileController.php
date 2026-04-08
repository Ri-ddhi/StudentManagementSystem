<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->isStudent() ? $user->student : ($user->isTeacher() ? $user->teacher : null);
        
        return view('profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'contact_number' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $user->update(['contact_number' => $request->contact_number]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password_hash)) {
                return back()->with('error', 'Current password is incorrect!');
            }
            $user->update(['password_hash' => Hash::make($request->new_password)]);
        }

        if ($user->isStudent() && $request->has('student_name')) {
            $user->student->update([
                'student_name' => $request->student_name,
                'address' => $request->address,
            ]);
        } elseif ($user->isTeacher() && $request->has('qualification')) {
            $user->teacher->update(['qualification' => $request->qualification]);
        }

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }
}