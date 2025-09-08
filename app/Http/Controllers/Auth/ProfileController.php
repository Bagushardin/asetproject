<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\UserProfile;
use App\Models\User;


class ProfileController extends Controller
{
    public function index()
    {
         return view('profile.index', [
            'users' => Auth::user()
        ]);
    }
 public function update(Request $request)
{
    $user = Auth::user();
    
    // Validasi
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,'.$user->id,
        'phone' => 'nullable|string|max:20',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'address' => 'nullable|string|max:255',
        'birthdate' => 'nullable|date'
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Update data user
    User::where('id_user', $user->id)->update([
        'name' => $request->name,
        'email' => $request->email
    ]);

    // Handle photo upload
    $photoPath = null;
    if ($request->hasFile('photo')) {
        // Hapus foto lama jika ada
        if ($user->profile && $user->profile->photo_path) {
        
            $oldPhotoPath = $user->profile->photo_path;
            if (file_exists(public_path('profile-photos/' . $oldPhotoPath))) {
                unlink(public_path('profile-photos/' . $oldPhotoPath));
            }
        }
        
        // Simpan foto baru
        $file = $request->file('photo');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('profile-photos');
        if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
        }
        $file->move($destinationPath, $fileName);
        $photoPath = $fileName;
    }

    // Update atau create profile
    UserProfile::updateOrCreate(
        ['user_id' => $user->id],
        [
            'phone' => $request->phone,
            'address' => $request->address,
            'birthdate' => $request->birthdate,
            'photo_path' => $photoPath ?? ($user->profile->photo_path ?? null)
        ]
    );

    return redirect()->route('profile.index')
        ->with('success', 'Profil berhasil diperbarui!');
}
}
