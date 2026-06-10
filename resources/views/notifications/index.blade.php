@php
    $typeStyles = ['info' => 'border-blue-200 bg-blue-50', 'success' => 'border-green-200 bg-green-50', 'warning' => 'border-amber-200 bg-amber-50', 'error' => 'border-red-200 bg-red-50'];
@endphp

@extends('layouts.app')
@section('title', __('Notifications'))
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">{{ __('Notifications') }}</h1>
            <p class="text-muted-foreground">{{ __('Stay updated on your CRM activity') }}</p>
        </div>
        <form action="{{ route('notifications.read-all') }}" method="POST">@csrf @method('PATCH')<button class="btn btn-secondary">{{ __('Mark all as read') }}</button></form>
    </div>
    <div class="space-y-3">
        @forelse ($notifications as $notification)
            <div class="card flex items-start justify-between p-4 {{ $notification->read ? 'opacity-60' : '' }} {{ $typeStyles[$notification->type->value] ?? '' }}">
                <div>
                    <p class="font-medium">{{ __($notification->title) }}</p>
                    <p class="text-sm text-muted-foreground">{{ __($notification->message) }}</p>
                    <p class="mt-1 text-xs text-muted-foreground">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @unless ($notification->read)
                    <form action="{{ route('notifications.read', $notification) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-ghost text-xs">{{ __('Mark read') }}</button></form>
                @endunless
            </div>
        @empty
            <div class="card p-12 text-center text-muted-foreground">{{ __('No notifications') }}</div>
        @endforelse
    </div>
    @if ($notifications->hasPages())<div>{{ $notifications->links() }}</div>@endif
</div>
@endsection
