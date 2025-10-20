<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store (request $request) {

$validated_data= $request->validate(
    [
        'name'=>'required|min:4',
         'email'=>'required|email',
        'subject'=>'required|min:4',
        'message'=>'required|min:10'

    ],
    );
    Contact::create($validated_data);

    return back()->with('response','تم إرسال طلبك');


    }
}
