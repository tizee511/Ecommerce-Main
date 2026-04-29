<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\EmailConfiguration;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $about = About::first();
        return view('frontend.pages.about', compact('about'));
    }



    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function handleContactForm(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => ['required', 'max:200'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'max:200'],
            'message' => ['required', 'max:1000']
        ]);

        $setting = EmailConfiguration::create([
            'email' => $request->email,
            'name' => $request->name,
            'subject' => $request->subject,
            'message' => $request->message,
            // 'password' => '12345678',
            // 'encryption' => 'tls'
        ]);

        // Mail::to($setting->email)->send(new Contact($request->subject, $request->message, $request->email));

        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'تم إرسال رسالتك بنجاح!'
        // ]);
        return response(['status' => 'success', 'message' => 'تم ارسال رسالتك بنجاح!']);

    }
}
