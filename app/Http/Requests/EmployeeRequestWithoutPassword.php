<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EmployeeRequestWithoutPassword extends EmployeeRequest
{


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
            'phone' => 'required'
        ];

    }

}
