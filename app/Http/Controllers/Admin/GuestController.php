<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GuestController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'guest')->paginate();
        
        return view('dashboard.v_guestuser', compact('users'));
    }

    public function show(User $user)
    {
        return view('dashboard.v_guestuser_show', compact('user'));
    }
}