<?php

namespace App\Http\Controllers;

use App\Caravane;
use App\caravane_itineraire;
use App\Centre;
use App\Http\Requests\CaravaneRequest;
use App\Location;
use App\Ville;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CaravaneController extends Controller
{

    public function index()
    {
        $caravanes =Centre::whereHas('caravane')->get();
        return View('admin.caravane.index',compact('caravanes','caravanes'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return View('admin.caravane.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CaravaneRequest $request)
    {
        //DB::transaction(function($request) use ($request) {
        $centre = new Centre();
        $centre->libelle = $request->input('libelle');
        $centre->save();



        $caravane = new Caravane();
        $caravane->description = $request->input('description');
        $caravane->slogan = $request->input('slogan');
        $caravane->objectif = $request->input('objectif');
        $caravane->duree = $request->input('duree');

        $centre->caravane()->save($caravane);
        //});

        return redirect('admin/caravane')->withType('success')->withMessage('La caravane a éte bien enregistré !');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $centre = Centre::with('caravane')->findOrFail($id);
        return View('admin.caravane.show',compact('centre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $centre = Centre::with('caravane')->findOrFail($id);
        return View('admin.caravane.edit',compact('centre'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CaravaneRequest $request, $id)
    {
        $centre = Centre::find($id);

        $centre->libelle = $request->input('libelle');
        $centre->save();

        $centre->caravane->description = $request->input('description');
        $centre->caravane->slogan = $request->input('slogan');
        $centre->caravane->objectif = $request->input('objectif');
        $centre->caravane->duree = $request->input('duree');

        $centre->caravane->save();


        return redirect('admin/caravane')->withType('success')->withMessage('La caravane a était modifier avec succées !');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $centre = Centre::find($id);
        /*if (count($centre->rdv))
        {
            // exists
        }*/
        $centre->delete();
        return redirect('admin/caravane')->withType('success')->withMessage('La caravane a était supprimer avec succées !');
    }

    public function itineraire (Centre $centre){
        $itineraires = $centre->caravane->itineraires;
        $villes = Ville::all();
        return View('admin.caravane.itineraire',compact('centre','itineraires','villes'));
    }

    public function addItineraire(Centre $centre, Request $request){
        $caravane_itineraire = new caravane_itineraire();

        $location = new Location();
        $location->libelle=$request->input('location');
        $location->lat=$request->input('lat');
        $location->long=$request->input('long');
        $location->zoom=$request->input('zoom');
        $location->save();

        $caravane_itineraire->caravane_id=$centre->id;
        $caravane_itineraire->date_debut = Carbon::createFromFormat('d/m/Y', $request->input('dateDebut'));
        $caravane_itineraire->date_fin = Carbon::createFromFormat('d/m/Y', $request->input('dateFin'));

        $caravane_itineraire->heure_debut = $request->input('heureDebut');
        $caravane_itineraire->heure_fin = $request->input('heureFin');

        $caravane_itineraire->ville_id = $request->input('ville');
        $caravane_itineraire->location_id = $location->id;

        $caravane_itineraire->save();
        //$request->session()->flash('success', 'L\'itineraire a était ajouter avec succées !');

        return redirect('admin/caravane')->withType('success')->withMessage('L\'itineraire a était ajouter avec succées !');


    }

    function updateItineraire(caravane_itineraire $caravane_itineraire,Request $request){
        $caravane_itineraire->date_debut = Carbon::createFromFormat('d/m/Y', $request->input('dateDebut'));
        $caravane_itineraire->date_fin = Carbon::createFromFormat('d/m/Y', $request->input('dateFin'));

        $caravane_itineraire->heure_debut = $request->input('heureDebut');
        $caravane_itineraire->heure_fin = $request->input('heureFin');

        $caravane_itineraire->ville_id = $request->input('ville');
        $caravane_itineraire->save();
        $caravane_itineraire->location->libelle=$request->input('location');
        $caravane_itineraire->location->lat=$request->input('lat');
        $caravane_itineraire->location->long=$request->input('long');
        $caravane_itineraire->location->zoom=$request->input('zoom');
        $caravane_itineraire->location->save();
        return redirect('admin/caravane')->withType('success')->withMessage('L\'itineraire a était modifié avec succées !');

    }

    function getListItineraire(Centre $centre){
        return $centre->caravane->itineraires;
    }


}
