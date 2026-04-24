<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ConfirmationEmail;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    //
    function sendEmail(){
        $to="aleenafarmanwebdev@gmail.com";
        $msg="dummy mail";
        $subject="Confirmation Email";

        Mail::to($to)->send(new ConfirmationEmail($msg,$subject));
    }
}
