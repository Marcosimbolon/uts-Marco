<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // app/Http/Controllers/Admin/SettingController.php

public function index()
{
    // Ambil semua data settings dan ubah ke array asosiatif (key => value)
    $settings = Setting::pluck('value', 'key')->all();
    return view('admin.settings.index', compact('settings'));
}

public function store(Request $request)
{
    // Iterate melalui semua input dari request
    foreach ($request->all() as $key => $value) {
        // Abaikan token dan method
        if (in_array($key, ['_token', '_method'])) continue;

        // Simpan atau update nilai setting
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    return redirect()->back()->with('success', 'Pengaturan SEO berhasil diperbarui.');
}
    //
}
