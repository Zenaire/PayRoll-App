<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = Auth::user();

        if ($request->hasFile('image')) {

            $fileName = time() . '.' . $request->image->extension();

            $request->image->storeAs(
                'profiles',
                $fileName,
                'public'
            );

            $user->update([
                'image' => 'profiles/' . $fileName
            ]);
        }

        return back();
    }
}