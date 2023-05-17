<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factures;

class FacturesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $factures = Factures::all();
        return view('Factures.index')->with([
            'factures' => $factures
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Factures.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
            $this->validate($request,[
                'bill_number' => 'required|numeric|unique:factures,bill_number',
                'sum' => 'required',
                'client' => 'required',
                'achat' => 'required',
                'date1' => 'required',
                'date2' => 'required'
    
            ]);
            Factures::create($request->except('_token')); 
            return redirect()->route('Factures.index')->with(['success'=>'bill added successfully']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $bill_number)
    {
       
        $facture=Factures::where('bill_number',$bill_number)->first();
        return view('Factures.show')->with([
            'facture'=>$facture
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $bill_number)
    {
        
        $facture=Factures::where('bill_number',$bill_number)->first();
        return view('Factures.edit')->with([
            'facture'=>$facture
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $bill_number)
    {
        $facture=Factures::where('bill_number',$bill_number)->first();
        $this->validate($request,[
           
            'bill_number' => 'required|numeric|unique:factures,id,'.$facture->bill_number,
            'sum' => 'required',
            'client' => 'required',
            'achat' => 'required',
            'date1' => 'required',
            'date2' => 'required'
        ]);
        $facture->update($request->except('_token','_method')); 
        return redirect()->route('Factures.index')->with(['success'=>'Bill updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $bill_number)
    {
        $facture=FactureS::where('bill_number',$bill_number)->first();
        $facture->delete(); 
        return redirect()->route('Factures.index')->with(['success'=>'Bill deleted successfully']);

    }
}
