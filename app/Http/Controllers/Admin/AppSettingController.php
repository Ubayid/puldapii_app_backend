<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function editAdminPhone()
    {
        $adminWhatsapp = AppSetting::getValue('admin_whatsapp', '');

        return view('admin.ustadz._admin_phone', compact('adminWhatsapp'));
    }

    public function updateAdminPhone(Request $request)
    {
        $request->validate([
            'admin_whatsapp' => ['required', 'string', 'max:20'],
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->admin_whatsapp);

        AppSetting::updateOrCreate(
            ['key' => 'admin_whatsapp'],
            ['value' => $phone]
        );

        return redirect()
            ->route('admin.settings.admin-phone.edit')
            ->with('success', 'Nomor admin berhasil diperbarui.');
    }
}