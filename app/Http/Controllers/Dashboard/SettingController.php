<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function website(Request $request)
    {
        $settings = Setting::first();

        if($request->isMethod('GET')) {
            return view('admin.settings.website', compact('settings'));
        }

        $data = $request->validate([
            'company_name' => 'required|string',
            'company_color' => 'nullable|string',
            'company_logo' => 'nullable|image',
            'signature' => 'nullable|image',
            'email' => 'nullable|string',
            'phone' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'telegram' => 'nullable|string',
            'messenger' => 'nullable|string',
        ]);

        $data['company_logo'] = $settings->company_logo;
        $data['signature'] = $settings->signature;

        if($request->hasFile('company_logo')) {
            $data['company_logo'] = upload_file($request->file('company_logo'), 'settings');
        }

        if($request->hasFile('signature')) {
            $data['signature'] = upload_file($request->file('signature'), 'settings');
        }
        
        $settings->update($data);

        return redirect()->back()->with('success', 'Settings updated');
    }

    public function address(Request $request)
    {
        $addresses = Address::get();

        if($request->isMethod('GET')) {
            return view('admin.settings.address', compact('addresses'));
        }

        if($request->isMethod('POST')) {
            
            $data = $request->validate([
                'title' => 'required|string',
                'street' => 'required|string',
                'district' => 'required|string',
                'zip' => 'required|string',
                'latitude' => 'nullable|string',
                'longitude' => 'nullable|string',
            ]);

            Address::create($data);

            return redirect()->back()->with('success', 'Address Added Successfully');
        }

        if($request->isMethod('PUT')) {
            
            $data = $request->validate([
                'id' => 'required|exists:addresses,id',
                'title' => 'required|string',
                'street' => 'required|string',
                'district' => 'required|string',
                'zip' => 'required|string',
                'latitude' => 'nullable|string',
                'longitude' => 'nullable|string',
            ]);

            Address::find($request->id)->update($data);

            return redirect()->back()->with('success', 'Address Updated Successfully');
        }
    }
}
