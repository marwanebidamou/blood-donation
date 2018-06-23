<?php

namespace App\Http\Controllers;

use App\Centre;
use App\Employee;
use App\Fonction;
use App\Http\Requests\EmployeeRequest;
use App\Http\Requests\EmployeeRequestWithoutPassword;
use App\Policies\EmployeePolicy;
use App\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\User;
use App\Donneur;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class EmployeeController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');


        //$request->user->employee->authorizeRoles(['Gestion des employées']);

        //Auth::user()->employee->id;//authorizeRoles(['Gestion des employées']);
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    /*protected function validator(array $data)
    {
        return Validator::make($data, [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',            
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'date_naissance' => 'required|date'
         ]);
    }*/


    public function index()
    {
        //
        //$this->authorize('index',Employee::class);

        $employees =User::whereHas('employee')->paginate(12);

        return View('admin.employee.index',compact('$employees','employees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $user = Auth::user();
        //$this->authorize('create',Employee::class);

        //$this->authorize('create',$user);


        $fonctions = Fonction::all(['libelle', 'id']);
        $centres = Centre::all();
        $roles = Role::all();
        return View('admin.employee.create',compact('fonctions','centres','roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeRequest $request)
    {

        //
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
            $user->photo=$request->image->store('images/employee');
        }
        //return dd($user);
        $user->save();
        $emp = new Employee();
        $emp->fonction_id=$request->input('fonction');


        $user->employee()->save($emp);
        $user->employee->centres()->attach($request->input('centres'));
        $user->employee->roles()->attach($request->input('roles'));



        return redirect('admin/employee')->withType('success')->withMessage('Employée ajouté avec succées');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $fonctions = Fonction::all(['libelle', 'id']);
        $emp = User::with('employee')->findOrFail($id);
        $centres = Centre::all();
        $roles = Role::all();
        return View('admin.employee.show',compact('fonctions','emp','centres','roles'));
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
    public function update(EmployeeRequestWithoutPassword $request, $id)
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
            $user->employee->fonction_id=$request->input('fonction');
            $user->employee->save();
            return redirect('admin/employee/'.$id)->withType('success')->withMessage('L\'employée a été modifier avec succées');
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





    public function SetCentres(Employee $employee,Request $request){
        $employee->centres()->detach();
        //dd($request);
        if ($request->input('Centre')){
            foreach ($request->input('Centre') as $key => $value){
                $employee->centres()->attach($value);
            }
        }

        return redirect('admin/employee/'.$employee->id)->withType('success')->withMessage('Les habilitations centres à était enregistrer avec succées');;
    }

    public function SetDroitSpeciales(Employee $employee,Request $request){
        $employee->roles()->detach();
        //dd($request);
        if ($request->input('Roles')){
            foreach ($request->input('Roles') as $key => $value){
                $employee->roles()->attach($value);
            }
        }


        return redirect('admin/employee/'.$employee->id)->withType('success')->withMessage('Les droits spéciales à était enregistrer avec succées');;
    }
}
