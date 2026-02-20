<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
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

        // dd($request->allFiles());

        foreach ($request->allFiles() as $key => $file) {

            $old_path = Setting::where('key' , $key)->first();

            if ($old_path && Storage::disk('public')->exists($old_path->value)) {
                Storage::disk('public')->delete($old_path->value);
            }

            $path = $file->store('settings', 'public');

            $data[$key] = $path;
        }


        // if ($request->hasFile('site_logo')) {
        //     $path = $request->file('site_logo')->store('settings', 'public');
        //     $data['site_logo'] = $path;
        // }

        // if ($request->hasFile('hero_image')) {
        //     $path = $request->file('hero_image')->store('settings', 'public');
        //     $data['hero_image'] = $path;
        // }

        // if ($request->hasFile('contact_image')) {
        //     $path = $request->file('contact_image')->store('settings', 'public');
        //     $data['contact_image'] = $path;
        // }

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
