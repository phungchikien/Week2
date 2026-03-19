<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    // Hiển thị trang profile
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    // Cập nhật thông tin
    public function update(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->update([
            'name'         => $request->name,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);

        return redirect('/profile');
    }
}