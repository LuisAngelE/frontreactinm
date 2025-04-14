<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends BaseController
{
    // Endpoint no en uso
    public function save(Request $request)
    {
        $request->validate(['fb' => 'required', 'linkedin' => 'required', 'whatsapp' => 'required', 'phone' => 'required', 'instagram' => 'required',]);

        $contact = Contact::create([ 'user_id' =>auth()->user()->getAuthIdentifier(),'fb' => $request->input('fb'), 'linkedin' => $request->input('linkedin'), 'whatsapp' => $request->input('whatsapp'), 'phone' => $request->input('phone'), 'instagram' => $request->input('isntagram'),]);

        return $this->successResponse(['data' => $contact], 201);
    }

}

