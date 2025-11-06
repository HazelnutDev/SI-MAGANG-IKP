<?php

namespace App\Http\Controllers;

use App\Mail\KirimEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function index() {
        Mail::to("noreply.simagang@gmail.com")->send(new KirimEmail());
        return "<h1>Email Sudah Terkirim</h1>";
    }
}
