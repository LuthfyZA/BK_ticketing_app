<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PaymentType; // ✅ TAMBAHAN
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show(Event $event)
    {
        $event->load(['tikets', 'kategori', 'user']);

        $paymentTypes = PaymentType::orderBy('nama')->get(); // ✅ TAMBAHAN

        return view('events.show', compact('event', 'paymentTypes')); // ✅ TAMBAHAN
    }
}
