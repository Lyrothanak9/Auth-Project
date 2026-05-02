<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index() {
        return view('ticket.create');
    }

    public function store(Request $request) {
        $request-> validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        Ticket::create([
            'title' => $request->title,
            'content' => $request->input('content'),
            'user_id' => Auth::id()
        ]);

        return back()->with('success', 'Ticket is created successfully');
    }
}
