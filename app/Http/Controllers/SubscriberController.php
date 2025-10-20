<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(request $request) {

$validate_date= $request->validate([
    'email'=>'required|email|unique:subscribers,email',
],['email.required'=>'يجب إدخال بريد إلكتروني',
'email.email'=>'لابد أن يكون الايميل(example@gmail.com)',
'email.unique'=>'الإيميل موجود مسبقا']);

Subscriber::create($validate_date);


return back()->with('response','Subscriber created Successfully');

    }
}
