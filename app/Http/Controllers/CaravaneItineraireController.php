<?php

namespace App\Http\Controllers;

use App\caravane_itineraire;
use Illuminate\Http\Request;

class CaravaneItineraireController extends Controller
{
    public function index()
    {
        return caravane_itineraire::all();
    }

    public function show($id)
    {
        return caravane_itineraire::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $itineraire = caravane_itineraire::findOrFail($id);
        $itineraire->update($request->all());

        return $itineraire;
    }

    public function store(Request $request)
    {
        $itineraire = caravane_itineraire::create($request->all());
        return $itineraire;
    }

    public function destroy($id)
    {
        $itineraire = caravane_itineraire::findOrFail($id);
        $itineraire->delete();
        return '';
    }
}
