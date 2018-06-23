<?php

namespace App\Http\Controllers;

use App\Centre;
use App\Rdv;
use App\User;
use App\Ville;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home');
    }


    public function SearchBlood()
    {
        $villes = Ville::all(['libelle', 'id']);

        return View('SearchBlood',compact('villes'));
    }

    public function SearchCenter(Request $request){
        $ville=$request->input('ville');
        $centre=$request->input('centre');

        $centres =Centre::whereHas('centreFixe');
        if ($centre){
            $centres=$centres->where('libelle', 'like', '%' . $centre . '%');
        }
        if ($ville){
            $centres=$centres->whereHas('centreFixe', function ($query) use ($ville) {
                $query->where('ville_id', '=', $ville);
            });
        }
        $centres=$centres->get();
        $villes = Ville::all();
        return View('SearchCenter',compact('centres','villes'));
    }

    public function ShowCenter(Centre $centre){

        return View('CentreProfil',compact('centre'));
    }


    public function ChangePassword(Request $request){

    }

    public function profile(){
        if (Auth::check()){
            if (!Auth::user()->is_employee())
            {
                $emp = Auth::user();
                $villes = Ville::all();
                return View('profile',compact('emp','villes'));
            }
        }
        return redirect('/')->withType('success')->withMessage('Veuillez Connecter en autant qu\'un donneur');;

    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();
        if ($user){
            $user->nom = $request->input('nom');
            $user->prenom = $request->input('prenom');
            $user->email = $request->input('email');
            $user->tel = $request->input('phone');
            $user->sexe = $request->input('sexe');
            $time = Carbon::createFromFormat('d/m/Y', $request->input('bdate'));
            //dd($time);
            $user->date_naissance = $time;
            if ($request->hasFile('image')){
                $oldImage=$user->getAttributes()['photo'];
                if ($oldImage){
                    Storage::delete($oldImage);

                }

                $user->photo=$request->image->store('images/employee');
            }
            $user->save();

            $user->donneur->ville_id=$request->input('ville');
            $user->donneur->groupe_sanguin=$request->input('groupe_sanguin');

            $user->donneur->save();

            return redirect('profile/')->withType('success')->withMessage('Votre profil a était modifier avec succées');;

        }

    }


    public function mesRdvs(){
        if (Auth::check()){
            if (Auth::user()->is_employee()!=1){
                $emp = Auth::user();
                $rdvs=Rdv::where('donneur_id',$emp->id)->get();
                return View('mesRdvs',compact('rdvs'));
            }
        }
        return redirect('/')->withType('success')->withMessage('Veuillez Connecter en autant qu\'un donneur');;

    }

    
}
