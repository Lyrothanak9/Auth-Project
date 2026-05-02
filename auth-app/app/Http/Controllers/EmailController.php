<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Email;
use Illuminate\Support\Facades\Auth;

class EmailController extends Controller
{
    public function index() {
        return view('email.create');
    }

    public function store(Request $request) {
        request()->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        Email::create([
            'title' => $request->title,
            'body' => $request->input('body'),
            'user_id' => Auth::id()
        ]);

        return back()->with('success', 'Email is created successfully');
    }
}
