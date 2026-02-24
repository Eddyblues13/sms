<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\TwilioService;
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

    public function send(Request $request, TwilioService $twilio)
    {
        $validated = $request->validate([
            'recipient_number' => 'required|string|min:10',
            'sender_name' => 'required|string|max:50',
            'message_body' => 'required|string|max:1600',
        ]);

        // Compose body with sender name prefix
        $body = "[{$validated['sender_name']}] {$validated['message_body']}";

        $result = $twilio->sendSms($validated['recipient_number'], $body);

        Message::create([
            'user_id' => Auth::id(),
            'recipient_number' => $validated['recipient_number'],
            'sender_name' => $validated['sender_name'],
            'message_body' => $validated['message_body'],
            'status' => $result['success'] ? 'sent' : 'failed',
            'twilio_sid' => $result['sid'],
        ]);

        if ($result['success']) {
            return back()->with('success', 'SMS sent successfully!');
        }

        return back()->with('error', 'Failed to send SMS: ' . $result['error'])
            ->withInput();
    }
}
