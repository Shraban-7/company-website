<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::get();

        return view('admin.clients', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'logo' => 'required|image|mimes:png,jpg,jpeg',
        ]);

        Client::create([
            'title' => $request->title,
            'logo' => upload_file($request->file('logo'), 'clients'),
        ]);

        return redirect()->back()->with('success', 'Client added successfully');
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'title' => 'required|string',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        $client->title = $request->title;

        if($request->hasFile('logo')) {
            delete_file($client->logo);
            $client->logo = upload_file($request->file('logo'), 'clients');
        }

        $client->save();

        return redirect()->back()->with('success', 'Client updated successfully');
    }

    public function delete(Client $client)
    {
        delete_file($client->logo);

        $client->delete();

        return redirect()->back()->with('success', 'Client deleted successfully');
    }
}
