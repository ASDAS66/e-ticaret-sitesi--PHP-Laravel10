<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\Contact;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function iletisimkaydet (Request $request)
    {
        // $validationdata = $request->validate([
        //     'name' => 'required|string|min:3',
        //     'email' => 'required|email',
        //     'subject' => 'required',
        //     'message' => 'required',
        // ]);
        // sağ kısısmdaki yerler bladedeki alanlar sol kısımdaki yerler ise veritabanındaki yerler

        $newdata=[
            'name'=> Str::ucfirst ($request->name),
            'email'=> $request->name,
            'subject'=> $request->subject,
            'message'=> $request->message,
            'ip'=>request()->ip(),
        ];
        $sonkaydedilen = Contact::create($newdata);
        return back()->withSuccess('Başarıyla gönderildi');



    }
}
