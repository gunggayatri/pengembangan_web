<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $setting = AppSetting::first();
        return view('admin.profile.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
            'wa_template' => 'nullable',
        ]);

        $setting = AppSetting::first();

        $setting->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'wa_template' => $request->wa_template,
        ]);

        return back()->with('success', 'Profile website berhasil diperbarui');
    }

    public function sendWa(Request $request)
    {
        $setting = AppSetting::first();

        $message = str_replace(
            '{nama}',
            $request->nama,
            $setting->wa_template
        );

        return redirect(
            'https://wa.me/'.$request->phone.'?text='.urlencode($message)
        );
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Anggota baru berhasil ditambahkan');
    }

}
