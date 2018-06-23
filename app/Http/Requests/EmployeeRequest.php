<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->employee()!=null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nom' => 'required|min:3|max:50',
            'prenom' => 'required|min:3|max:50',
            'email' => 'required|email',
            'bdate' => 'date_format:"d/m/Y"|required',
            'pwd' => 'required|min:6',
            'cpwd' => 'required|same:pwd',
            'phone' => 'required'
        ];

    }

    public function attributes()
    {
        return[
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'email' => 'Email',
            'bdate' => 'Date de naissance',
            'pwd' => 'Mot de passe',
            'cpwd' => 'Confirmation de mot de passe',
            'phone' => 'Télephone'
        ];

    }

    protected function failedAuthorization()
    {
        return "ljlkj";
    }
}
