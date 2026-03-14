@extends('layouts.app')

@section('title', 'Inbox')

@section('content')
<h2 class="mb-4">📬 Inbox</h2>

<div class="mb-3">
    <a href="{{ route('messages.sent') }}" class="btn btn-outline-secondary btn-sm">View Sent Messages</a>
</div>

@if($messages->count() == 0)
    <div class="alert alert-info">No messages yet.</div>
@else
    <div class="list-group">
        @foreach($messages as $msg)
            <div class="list-group-item {{ !$msg->is_read ? 'list-group-item-warning' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong>From: {{ $msg->sender->name }}</strong>
                        @if(!$msg->is_read)
                            <span class="badge bg-warning text-dark ms-2">New</span>
                        @endif
                        <p class="mb-1 mt-1">{{ $msg->message }}</p>
                        <small class="text-muted">
                            About: <a href="{{ route('vehicles.show', $msg->vehicle->id) }}">{{ $msg->vehicle->title }}</a>
                            &bull; {{ $msg->created_at->diffForHumans() }}
                        </small>
                    </div>
                    @if(!$msg->is_read)
                        <form method="POST" action="{{ route('messages.read', $msg->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success">Mark Read</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
