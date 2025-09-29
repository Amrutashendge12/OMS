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

        // Handle profile image upload same as store/update
        if ($request->hasFile('profile')) {
            $profile = $request->file('profile');

            // Delete old profile if exists
            if ($user->profile && file_exists(public_path($user->profile))) {
                unlink(public_path($user->profile));
            }

            $path = time() . '_' . $profile->getClientOriginalName();
            $profile->move(public_path('uploads/profile'), $path);
            $validated['profile'] = 'uploads/profile/' . $path;
        }

        // Check if any changes exist
        $changes = array_diff_assoc($validated, $user->only(array_keys($validated)));

        if (!empty($changes)) {
            $user->update($validated);
            return redirect()->back()->with('success', 'Profile updated successfully.');
        }

        return redirect()->back(); // No changes made
    }


}

