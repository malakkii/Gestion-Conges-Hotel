<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserver;

class ReserverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservers = Reserver::all();
        return view('Reservation.index')->with([
            'Reserver' => $reservers
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'numagent' => 'required|numeric',
            'name' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required',
            'date1' => 'required|',
            'date2' => 'required',
            'villeH' => 'required',
            'hotel' => 'required',
            'nbrperso' => 'required',
            'email' => 'required'

        ]);
        Reserver::create($request->except('_token')); 
        return redirect()->route('Reservation.index')->with(['success'=>'Reservation added successfully']);
         }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
