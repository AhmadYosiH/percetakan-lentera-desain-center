<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role_id', '!=', 2)->get();

        return view('admin.users', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'kontak' => 'nullable|string|max:20',
            'status' => 'required|in:0,1',
        ]);

        $user = User::findOrFail($id);

        $user->name   = $request->name;
        $user->kontak = $request->kontak;
        $user->status = $request->status;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }
}
