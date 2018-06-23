<?php

namespace App\Http\Controllers;

use App\Centre;
use App\CentreFixe;
use App\Http\Requests\CenterRequest;
use App\Location;
use App\Ville;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CentreFixeController extends Controller
{
    //

    public function __construct()
    {
        //$this->middleware('auth');
    }


    public function index()
    {
        $centres =Centre::whereHas('centreFixe')->get();
        return View('admin.centre.index',compact('centres','centres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $villes = Ville::all(['libelle', 'id']);

        return View('admin.centre.create',compact('villes','villes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CenterRequest $request)
    {
        //DB::transaction(function($request) use ($request) {
            $centre = new Centre();
            $centre->libelle = $request->input('libelle');
            $centre->save();

            $location = new Location();
            $location->libelle=$request->input('location');
            $location->lat=$request->input('lat');
            $location->long=$request->input('long');
            $location->zoom=$request->input('zoom');
            $location->save();

            $centre_fixe = new CentreFixe();
            $centre_fixe->ville_id = $request->input('ville');
            $centre_fixe->adresse = $request->input('adresse');
            $centre_fixe->location_id = $location->id;
            if ($request->hasFile('image')){
                $centre_fixe->image=$request->image->store('images/centres');
            }
            $centre->centreFixe()->save($centre_fixe);
        //});

        return redirect('admin/centre')->withType('success')->withMessage('Le centre a éte bien enregistré !');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $villes = \VillesTableSeeder::all(['libelle', 'id']);
        $centre = Centre::with('centreFixe')->findOrFail($id);
        return View('admin.centre.show',compact('villes','centre'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $centre = Centre::with('centreFixe')->findOrFail($id);
        $villes = Ville::all(['libelle', 'id']);
        return View('admin.centre.edit',compact('centre','villes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $centre = Centre::find($id);

        $centre->libelle = $request->input('libelle');
        $centre->save();

        $centre->centreFixe->ville_id = $request->input('ville');
        $centre->centreFixe->adresse = $request->input('adresse');
        if ($request->hasFile('image')){
            $centre->centreFixe->image=$request->image->store('images/centres');
        }
        $centre->centreFixe->save();
        $centre->centreFixe->location->libelle=$request->input('location');
        $centre->centreFixe->location->lat=$request->input('lat');
        $centre->centreFixe->location->long=$request->input('long');
        $centre->centreFixe->location->zoom=$request->input('zoom');
        $centre->centreFixe->location->save();
        return redirect('admin/centre')->withType('success')->withMessage('Le centre a éte modifier avec succées !');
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
        return redirect('admin/centre')->withType('success')->withMessage('Le centre a éte supprimer avec succées !');
    }
}
