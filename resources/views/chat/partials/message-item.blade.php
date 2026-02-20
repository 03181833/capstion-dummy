@php
    $isOwn = $message->user_id == Auth::id();
@endphp

<div class="message mb-3 {{ $isOwn ? 'text-end' : '' }}">
    <div class="d-inline-block {{ $isOwn ? 'bg-primary text-white' : 'bg-light' }}" 
         style="max-width: 70%; padding: 10px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div><small><strong>{{ $message->user->name }}</strong></small></div>
        <div>{{ $message->message }}</div>
        <div><small>{{ $message->created_at->format('h:i A') }}</small></div>
    </div>
</div>