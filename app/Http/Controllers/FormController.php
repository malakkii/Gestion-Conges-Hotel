<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function submit(Request $request)
    {
        // Process and store the submitted form data
        // E.g., save it to a database or perform any other necessary actions

        // Retrieve the submitted form data
        $name = $request->input('name');
        $email = $request->input('email');

        // Pass the data to a view
        return view('table')->with('name', $name)->with('email', $email);
    }
}
