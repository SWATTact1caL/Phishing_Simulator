<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;

class CampaignController extends Controller
{
   public function index()
{
    return view('campaigns.index', [
        'campaigns' => Campaign::latest()->get()
    ]);
}

public function create()
{
    return view('campaigns.create');
}

public function store(Request $request)
{
    $request->validate([
        'subject' => 'required',
        'email_body' => 'required',
        'phishing_link' => 'required|url'
    ]);

    Campaign::create($request->all());

    return redirect()
        ->route('campaigns.index')
        ->with('success', 'Campaign created successfully.');
}
}
