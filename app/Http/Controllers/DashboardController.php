<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Surat_masuk;
use App\Models\surat_keluar;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function create()
    {
        return view('dashboard.create.create');
    }

    public function template()
    {
        return view('dashboard.create.surattemplate');
    }
    public function tambah()
    {
        return view('dashboard.create.tambahtemplate');
    }

    public function index()
    {
        $count = [
            'admin' => User::whereRole('admin')->count(),
            'guest' => User::whereRole('guest')->count(),
            'surat_masuk' => Surat_masuk::count(),
            'surat_keluar' => surat_keluar::count(),
        ];
        $overview['inbox'] = Surat_masuk::whereNotNull('user_id')->where('status', false)->take(3)->get();

        $todo = Task::all();

        return view('dashboard.v_dashboard', compact('count', 'todo', 'overview'));
    }


    public function adminuser()
    {
        $users = User::whereRole('admin')->get();

        return view('dashboard.v_adminuser', compact('users'));
    }


    public function dataadmin()
    {
        return view('dashboard.profil.v_dataadmin');
    }

    public function dataadmin_update(Request $request)
    {
        $request->validate([
            'name' => 'required|min:4|max:255',
            'email' => 'required|email|min:12|unique:users,email,' . auth()->user()->id,
            'nip' => 'nullable|numeric|unique:users,nip,' . auth()->user()->id,
            'password' => 'nullable|min:6',
            'picture' => 'nullable|mimes:jpg,jpeg,png',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->nip = $request->nip;
        $user->no_hp = $request->no_hp;
        $user->save();

        if ($request->has('picture') && $request->file('picture')->isValid()) {
            if (isset($user->media[0])) {
                $user->media[0]->delete();
            }

            $user->addMediaFromRequest('picture')
                ->toMediaCollection('user_profile_picture');
        }

        return redirect()
            ->back()
            ->withSuccess('Berhasil memperbarui data admin');
    }


    public function ubahemail()
    {
        return view('dashboard.profil.v_ubahemail');
    }
    public function ubahpassword()
    {
        return view('dashboard.profil.v_ubahpassword');
    }

    public function trash()
    {
        return view('dashboard.v_trash');
    }
}