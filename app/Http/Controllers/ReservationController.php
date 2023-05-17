<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations  = Reservation::all();
        return view('Reservation.index')->with([
            'Reservation' => $reservations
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
            'numagent' => 'required|numeric|unique:reservations,numagent',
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
        Reservation::create($request->except('_token')); 
        return redirect()->route('Reservation.index')->with(['success'=>'Reservation added successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reservations=Reservation::where('numagent',$id)->first();
        return view('Reservation.show')->with([
            'Reservation'=>$reservations 
        ]);   
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reservations=Reservation::where('numagent',$id)->first();
        return view('Reservation.edit')->with([
            'Reservation'=>$reservations
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
        $reservations=Reservation::where('numagent',$id)->first();
        $this->validate($request,[
            'numagent' => 'required|numeric|unique:reservations,id,numagent',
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
        $reservations->update($request->except('_token','_method')); 
        return redirect()->route('Reservation.index')->with(['success'=>'Reservation updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservations=Reservation::where('numagent',$id)->first();
        $reservations->delete(); 
        return redirect()->route('Reservation.index')->with(['success'=>'Reservation deleted successfully']);
    }
}
