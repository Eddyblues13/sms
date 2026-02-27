<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\TermiiService;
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

    public function send(Request $request, TermiiService $termii)
    {
        $validated = $request->validate([
            'recipient_number' => 'required|string|min:10',
            'sender_name' => 'nullable|string|max:11',
            'message_body' => 'required|string|max:1600',
        ]);

        $senderName = $validated['sender_name'] ?? null;

        // Use Number API (no sender ID needed) or Messaging API if sender ID provided
        if (!empty($senderName)) {
            $result = $termii->sendSms(
                $validated['recipient_number'],
                $validated['message_body'],
                $senderName
            );
        } else {
            $result = $termii->sendViaNumber(
                $validated['recipient_number'],
                $validated['message_body']
            );
        }

        Message::create([
            'user_id' => Auth::id(),
            'recipient_number' => $validated['recipient_number'],
            'sender_name' => $senderName ?? 'Auto Number',
            'message_body' => $validated['message_body'],
            'status' => $result['success'] ? 'sent' : 'failed',
            'termii_message_id' => $result['message_id'],
        ]);

        if ($result['success']) {
            return back()->with('success', 'SMS sent successfully!');
        }

        return back()->with('error', 'Failed to send SMS: ' . $result['error'])
            ->withInput();
    }
}
