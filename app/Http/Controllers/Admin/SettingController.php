<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method', 'site_logo', 'hero_image', 'contact_image');


        foreach ($request->allFiles() as $key => $file) {

            $old_path = Setting::where('key', $key)->first();

            if ($old_path && Storage::disk('public')->exists($old_path->value)) {
                Storage::disk('public')->delete($old_path->value);
            }

            $path = $file->store('settings', 'public');

            $data[$key] = $path;
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        flash()->success(__('messages.settings updated successfuly'));
        return redirect()->back();
    }
}
