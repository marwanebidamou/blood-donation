<?php

namespace App\Http\Controllers;

use App\Centre;
use App\don;
use App\Donneur;
use App\Rdv;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function create(){
        //$this->authorize('create');

        return view('admin.employee.create');
    }

    public function store(cvRequest $request){
        return dd($request);
    }

    public function home(){
        if (Auth::check() && Auth::user()->is_employee()) {
            $countDonneur=Donneur::all()->count();
            $countRdv=Rdv::all()->count();
            $countDon=don::all()->count();
            $countCentres=Centre::all()->count();

            $users =User::whereHas('donneur')->orderBy('id','desc')->take(5)->get();
            $centres =Centre::whereHas('centreFixe')->orderBy('id','asc')->take(5)->get();

            return view('admin.home',compact('countDonneur','countRdv','countDon','users','centres','countCentres'));
        }
        else{
            return redirect('/');
        }
    }
}
