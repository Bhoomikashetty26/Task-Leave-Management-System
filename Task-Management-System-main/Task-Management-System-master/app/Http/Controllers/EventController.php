<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    
    
        public function index()
        {
            return response()->json(Event::all());
        }
    
        public function store(Request $request)
        {
            $event = Event::create($request->all());
            return response()->json(['success' => 'Event saved!', 'event' => $event]);
        }
    
}

