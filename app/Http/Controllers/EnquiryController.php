<?php

namespace App\Http\Controllers;

use App\Rules\ReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function send()
    {
        // request()->validate([
        //     'g-recaptcha-response' => ['required', new ReCaptcha]
        // ]);

        $data = array(
            'name' => request()->input('name'),
            'email' => request()->input('email'),
            'messages' => request()->input('message')
        );

        Mail::send('public.enquiry-mail', $data, function ($message) use ($data) {
            $message->to('muhammadilyasamran@gmail.com')->subject('Lunara Spa Enquiry & Feedback');
            $message->from('kiritokirito175@gmail.com', 'Lunara Spa Enquiry & Feedback');
        });

        return back()->with('success-center', 'Message successfully sent');
    }
}
