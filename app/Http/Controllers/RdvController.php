<?php

namespace App\Http\Controllers;

use App\Caravane;
use App\caravane_itineraire;
use App\Centre;
use App\Rdv;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RdvController extends Controller
{
    public function create()
    {
        //
        //$user = Auth::user();
        //$this->authorize('create',Employee::class);

        //$this->authorize('create',$user);


        $centres = Centre::whereHas('centreFixe')->get();
        $caravanes = Centre::whereHas('caravane')->get();
        $caravane_itineraire = caravane_itineraire::all();
        $donneurs =  User::whereHas('donneur')->get();

        return View('admin.rdv.create',compact('centres','donneurs','caravanes','caravane_itineraire'));
    }

    public function store(Request $request)
    {
        //return $request;
        $rdv = new Rdv();
        $rdv->donneur_id = $request->input('donneur');

        if ($request->input('isCentre')=='on'){
            $rdv->centre_id = $request->input('centre');
        }
        else{
            $rdv->centre_id = $request->input('caravane');
            $rdv->itineraire_id = $request->input('caravane_itineraire');
        }
        $rdv->date_planifier = Carbon::createFromFormat('d/m/Y', $request->input('date_planifiee'));
        $rdv->heure_planifier = $request->input('heure_planifiee');
        $rdv->observation = $request->input('observation');

        $rdv->save();
        return redirect('admin/rdv')->withType('success')->withMessage('Le rendez-vous a éte bien enregistré !');
    }

    public function index()
    {
        $rdvs =Rdv::all();
        return View('admin.rdv.index',compact('rdvs'));
    }


    public function get_list_centres(){
        $centres = Centre::whereHas('centreFixe')->get();
        return $centres;
    }

    public function get_list_caravanes(){
        $centres = Centre::whereHas('caravane')->get();
        return $centres;
    }

    public function get_list_caravane_itineraire(Caravane $caravane){
        return Caravane::with('itineraires.location','itineraires.ville')->find($caravane->id)->itineraires;
    }

    public function confirmRdv(Rdv $rdv){
        $rdv->statut='Confirmé';
        $rdv->save();
        return redirect('admin/rdv')->withType('success')->withMessage('Rendez-vous a était confirmer avec succées');
    }
    public function annulerRdv(Rdv $rdv){
        $rdv->statut='Annulé';
        $rdv->save();
        return redirect('admin/rdv')->withType('success')->withMessage('Rendez-vous a était annuler avec succées');

    }
}
