<?php

namespace App\Http\Controllers\Dashboard\Common;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    //functions for clients
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return view('admin.home.partner.index', compact('partners'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required',
                'logo' => 'required',
            ]);
            $partner = Partner::create([
                'title' => $request->title,
                'logo' => $this->uploadImage(request()->file('logo')),
            ]);
            // session()->flash('success', 'Partners Created');
            return redirect()->route('partner.index')->with('success', 'Partner Created');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  $id)
    {
        $partner = Partner::findOrFail($id);
        $requestData = [
            'title' => $request->title,
        ];

        if ($request->hasFile('logo')) {
            $requestData['logo'] = $this->uploadImage(request()->file('logo'));
        }
        $partner->update($requestData);
        session()->flash('success', 'Partner Updated');
        return redirect()->route('partner.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        $partner->delete();
        session()->flash('success', 'Partner  Deleted');
        return redirect()->route('partner.index');
    }

    public function uploadImage($file)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        'Image'::make($file)->resize(200, 200)->save(storage_path() . '/app/public/common/partner/' . $fileName);
        return $fileName;
    }
}
