<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMailRequest;
use App\Mail\ContactMail;
use Throwable;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('website.contact.index');
    }

    public function send(SendMailRequest $request)
    {
        $data = $request->validated();
        try {
            Mail::to('bdallhmghary52@gmail.com')->send(new ContactMail($data));
        } catch (Throwable $ex) {
            flash()->error($ex->getMessage());
            return redirect()->back();
        }
        flash()->success(__('messages.your message send successfuly'));
        return redirect()->back();
    }
}
