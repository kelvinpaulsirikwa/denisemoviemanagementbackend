<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'dp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $updateData = [
            'username' => $request->username,
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('dp')) {
            // Delete old image if exists
            if ($user->dp) {
                $oldImagePath = storage_path('app/public/' . $user->dp);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $updateData['dp'] = $request->file('dp')->store('users/dp', 'public');
        }

        $user->update($updateData);

        return redirect()->back()
            ->with('success', 'Profile updated successfully.');
    }
}
