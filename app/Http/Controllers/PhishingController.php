<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PhishingController extends Controller
{
    public function showLoginPage()
    {
        return view('phishing.facebook');
    }

    public function captureCredentials(Request $request)
    {
        return redirect('https://www.facebook.com');
    }
}