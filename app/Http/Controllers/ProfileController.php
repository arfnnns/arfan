<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        $path = $request->file('photo')->store('photos', 'public');

        $user = Auth::user();
        $user->photo = $path;
        $user->save();

        return back()->with('success', 'Foto berhasil diupload!');
    }
}

