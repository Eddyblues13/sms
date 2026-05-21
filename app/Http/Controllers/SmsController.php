<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SmsController extends Controller
{
    public function index()
    {
        $messages = Message::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('sms.dashboard', compact('messages'));
    }

    public function send(Request $request, BrevoService $brevo)
    {
        $validated = $request->validate([
            'recipient_number' => 'required|string|min:10',
            'message_body' => 'required|string|max:1600',
        ]);

        $result = $brevo->sendSms(
            $validated['recipient_number'],
            $validated['message_body'],
            $request->input('sender_name')
        );

        Message::create([
            'user_id' => Auth::id(),
            'recipient_number' => $validated['recipient_number'],
            'sender_name' => $request->input('sender_name') ?: config('services.brevo.sender'),
            'message_body' => $validated['message_body'],
            'status' => $result['success'] ? 'sent' : 'failed',
            'brevo_message_id' => $result['message_id'],
        ]);

        if ($result['success']) {
            return back()->with('success', 'SMS sent successfully!');
        }

        return back()->with('error', 'Failed to send SMS: '.$result['error'])
            ->withInput();
    }
}
