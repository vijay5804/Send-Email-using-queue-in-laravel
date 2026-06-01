<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SampleJob;

class MailController extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Testing mail using queue',
            'body' => 'This is a body testing'
        ];

        Mail::to('2004vijayvijay@gmail.com')->queue(new TestMail($data));

        dd("sent email...");
    }
}
