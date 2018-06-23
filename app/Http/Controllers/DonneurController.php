<?php

namespace App\Http\Controllers;

use App\Donneur;
use App\User;
use App\Ville;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DonneurController extends Controller
{
    //
    public function index()
    {
        $donneurs =User::whereHas('donneur')->paginate(12);

        return View('admin.donneur.index',compact('donneurs'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $villes = Ville::all();
        return View('admin.donneur.create',compact('villes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        //
        //return $request;
        $user = new User();
        $user->nom = $request->input('nom');
        $user->prenom = $request->input('prenom');
        $user->email = $request->input('email');
        $user->tel = $request->input('phone');
        $user->sexe = $request->input('sexe');

        $time = Carbon::createFromFormat('d/m/Y', $request->input('bdate'));
        //dd($time);
        $user->date_naissance = $time;
        $user->password = Hash::make($request->input('pwd'));
        if ($request->hasFile('image')){
            $user->photo=$request->image->store('images/donneurs');
        }
        //return dd($user);
        $user->save();
        $donneur = new Donneur();
        $donneur->ville_id=$request->input('ville');
        $donneur->groupe_sanguin=$request->input('groupe_sanguin');


        $user->donneur()->save($donneur);

        return redirect('admin/donneur')->withType('success')->withMessage('Donneur ajouté avec succées');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $villes = Ville::all(['libelle', 'id']);
        $emp = User::with('donneur')->findOrFail($id);

        return View('admin.donneur.show',compact('villes','emp'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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


        $user = User::find($id);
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

            return redirect('admin/donneur/'.$id)->withType('success')->withMessage('Le donneur a été modifier avec succées');;

        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
