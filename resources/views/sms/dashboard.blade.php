@extends('layouts.layout')
@section('title', 'Dashboard — SMS Sender')

@section('content')
<div class="container">
    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Send SMS Form --}}
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
            <h2>Send New SMS</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('sms.send') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="recipient_number">Recipient Number</label>
                        <input type="text" id="recipient_number" name="recipient_number" class="form-control" placeholder="2349012672711" value="{{ old('recipient_number') }}" required>
                        <p class="form-hint">International format without + (e.g. 2349012672711)</p>
                        @error('recipient_number') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label for="sender_name">Sender ID <span style="color: var(--gray-400); font-weight: normal;">(optional)</span></label>
                        <input type="text" id="sender_name" name="sender_name" class="form-control" placeholder="Leave empty to use auto number" value="{{ old('sender_name') }}" maxlength="11">
                        <p class="form-hint">Leave empty to send from an auto-generated Termii number</p>
                        @error('sender_name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="message_body">Message</label>
                    <textarea id="message_body" name="message_body" class="form-control" placeholder="Type your message here..." required>{{ old('message_body') }}</textarea>
                    <p class="form-hint">Maximum 1600 characters</p>
                    @error('message_body') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    Send SMS
                </button>
            </form>
        </div>
    </div>

    {{-- Sent Messages History --}}
    <div class="card">
        <div class="card-header">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>
            </svg>
            <h2>Sent Messages</h2>
        </div>

        @if ($messages->isEmpty())
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <p>No messages sent yet. Send your first SMS above!</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Sender Name</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Sent At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $msg)
                        <tr>
                            <td style="font-weight: 500;">{{ $msg->recipient_number }}</td>
                            <td>{{ $msg->sender_name }}</td>
                            <td style="max-width: 280px;">{{ Str::limit($msg->message_body, 80) }}</td>
                            <td>
                                <span class="badge {{ $msg->status === 'sent' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($msg->status) }}
                                </span>
                            </td>
                            <td style="white-space: nowrap; color: var(--gray-400); font-size: 0.8rem;">
                                {{ $msg->created_at->format('M d, Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($messages->hasPages())
                <div class="pagination-wrap">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
