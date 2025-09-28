<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function myProfile()
    {
        $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }
    public function editProfile()
    {
        $user = Auth::user();
        return view('admin.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'mobile_no' => 'nullable|string|max:15',
            'gender' => 'nullable|string|in:male,female',
            'address' => 'nullable|string',
            'education' => 'nullable|string|max:255',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile')) {
            $path = $request->file('profile')->store('profiles', 'public');
            $validated['profile'] = $path;
        }

        // 🔍 Check if anything has changed
        $changes = array_diff_assoc($validated, $user->only(array_keys($validated)));

        if (!empty($changes)) {
            $user->update($validated);
            return redirect()->back()->with('success', 'Profile updated successfully.');
        }

        return redirect()->back(); // No flash message
    }

}

