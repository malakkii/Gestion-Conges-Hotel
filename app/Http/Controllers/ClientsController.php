<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return view('clients.index')->with([
            'clients' => $clients
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'client_number' => 'required|numeric|unique:clients,client_number',
            'name' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'Email' => 'required'

        ]);
        Client::create($request->except('_token')); 
        return redirect()->route('clients.index')->with(['success'=>'Client added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $client_number)
    {
        $client=Client::where('client_number',$client_number)->first();
        return view('clients.show')->with([
            'client'=>$client 
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $client_number)
    {
        $client=Client::where('client_number',$client_number)->first();
        return view('clients.edit')->with([
            'client'=>$client
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $client_number)
    {
        $client=Client::where('client_number',$client_number)->first();
        $this->validate($request,[
            'client_number' => 'required|numeric|unique:clients,id,' .$client->client_number,
            'name' => 'required',
            'phone' => 'required|numeric',
            'Email' => 'required', 
            'address' => 'required'

        ]);
        $client->update($request->except('_token','_method')); 
        return redirect()->route('clients.index')->with(['success'=>'Client updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $client_number)
    {
        $client=Client::where('client_number',$client_number)->first();
        $client->delete(); 
        return redirect()->route('clients.index')->with(['success'=>'Client deleted successfully']);


    }
}
