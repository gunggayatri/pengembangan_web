<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        $setting = DB::table('app_settings')->first();
        return view('admin.profile.index', compact('setting'));
    }

    
    public function update(Request $request)
    {
        DB::table('app_settings')->updateOrInsert(
            ['id' => 1], // kunci utama (PASTI ADA SATU BARIS)
            [
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'wa_template' => $request->wa_template,
            'updated_at'  => now(),
            'created_at'  => now(),
        ]);
        return back()->with('success', 'Pengaturan berhasil disimpan');
    }


    public function sendWa(Request $request)
    {
        $setting = DB::table('app_settings')->first();

        $msg = str_replace(
            '{nama}',
            $request->nama,
            $setting->wa_template
        );

        return redirect(
            'https://wa.me/' . $request->phone . '?text=' . urlencode($msg)
        );
    }
}
