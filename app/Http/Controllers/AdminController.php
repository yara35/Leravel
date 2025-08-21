<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class AdminController extends Controller
{
    public function usersList()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }
    public function changeUserRole(User $user)
    {
        $user->is_admin = !$user->is_admin;
        $user->save();
        return redirect()->route('admin.users.index')->with('success', 'User role updated successfully.');
    }
}
