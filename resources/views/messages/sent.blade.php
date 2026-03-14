@extends('layouts.app')

@section('title', 'Sent Messages')

@section('content')
<h2 class="mb-4">📤 Sent Messages</h2>

<div class="mb-3">
    <a href="{{ route('messages.inbox') }}" class="btn btn-outline-secondary btn-sm">Back to Inbox</a>
</div>

@if($messages->count() == 0)
    <div class="alert alert-info">You have not sent any messages yet.</div>
@else
    <div class="list-group">
        @foreach($messages as $msg)
            <div class="list-group-item">
                <strong>To: {{ $msg->receiver->name }}</strong>
                <p class="mb-1 mt-1">{{ $msg->message }}</p>
                <small class="text-muted">
                    About: <a href="{{ route('vehicles.show', $msg->vehicle->id) }}">{{ $msg->vehicle->title }}</a>
                    &bull; {{ $msg->created_at->diffForHumans() }}
                    &bull;
                    @if($msg->is_read)
                        <span class="text-success">Read</span>
                    @else
                        <span class="text-muted">Unread</span>
                    @endif
                </small>
            </div>
        @endforeach
    </div>
@endif
@endsection
