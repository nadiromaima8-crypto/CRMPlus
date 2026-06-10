@extends('layouts.app')
@section('title', __('Settings'))
@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold">{{ __('Settings') }}</h1>
        <p class="text-muted-foreground">
            @if (auth()->user()->canManageSettings())
                {{ __('Manage your account settings and preferences') }}
            @else
                {{ __('Manage your profile and password') }}
            @endif
        </p>
    </div>

    <div class="card p-6">
        <h2 class="mb-4 text-lg font-semibold">{{ __('Profile Information') }}</h2>
        <form method="POST" action="{{ route('settings.profile') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="flex justify-center pb-4">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" class="h-24 w-24 rounded-full object-cover" alt="">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-primary text-2xl text-primary-foreground">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @endif
            </div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Profile Picture') }}</label><input type="file" name="avatar" accept="image/*" class="input"></div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">{{ __('Name') }}</label><input name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
                <div><label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input"></div>
            </div>
            <div><label class="mb-1 block text-sm font-medium">{{ __('Role') }}</label><input value="{{ __($user->role->label()) }}" disabled class="input bg-muted"></div>
            <button type="submit" class="btn btn-primary">{{ __('Save Profile') }}</button>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="mb-4 text-lg font-semibold">{{ __('Change Password') }}</h2>
        <form method="POST" action="{{ route('settings.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div><label class="mb-1 block text-sm font-medium">{{ __('Current Password') }}</label><input type="password" name="current_password" required class="input"></div>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="mb-1 block text-sm font-medium">{{ __('New Password') }}</label><input type="password" name="password" required class="input" minlength="8"></div>
                <div><label class="mb-1 block text-sm font-medium">{{ __('Confirm Password') }}</label><input type="password" name="password_confirmation" required class="input"></div>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Update Password') }}</button>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="mb-4 text-lg font-semibold">{{ __('Language') }}</h2>
        <form method="POST" action="{{ route('settings.locale') }}" class="flex flex-wrap gap-2">
            @csrf @method('PUT')
            @foreach (['en' => 'English (EN)', 'fr' => 'Français (FR)', 'es' => 'Español (ES)', 'ar' => 'العربية (AR)'] as $code => $label)
                <button type="submit" name="locale" value="{{ $code }}" class="btn {{ app()->getLocale() === $code ? 'btn-primary' : 'btn-secondary' }}">{{ $label }}</button>
            @endforeach
        </form>
    </div>

    @if (auth()->user()->canManageSettings())
        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">{{ __('Notification Preferences') }}</h2>
            <form method="POST" action="{{ route('settings.notifications') }}" class="space-y-3">
                @csrf @method('PUT')
                @foreach (['email_notifications' => 'Email notifications', 'push_notifications' => 'Push notifications', 'weekly_reports' => 'Weekly reports', 'deal_updates' => 'Deal updates', 'task_reminders' => 'Task reminders'] as $key => $label)
                    <label class="flex items-center gap-3"><input type="checkbox" name="{{ $key }}" value="1" {{ $user->$key ? 'checked' : '' }} class="rounded"><span>{{ __($label) }}</span></label>
                @endforeach
                <button type="submit" class="btn btn-primary mt-2">{{ __('Save Preferences') }}</button>
            </form>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="card p-6">
                <h2 class="mb-4 text-lg font-semibold">{{ __('Theme') }}</h2>
                <form method="POST" action="{{ route('settings.theme') }}" class="flex gap-2">
                    @csrf @method('PUT')
                    @foreach (['light', 'dark', 'system'] as $theme)
                        <button type="submit" name="theme" value="{{ $theme }}" class="btn {{ $user->theme === $theme ? 'btn-primary' : 'btn-secondary' }} capitalize">{{ __($theme) }}</button>
                    @endforeach
                </form>
            </div>
            <div class="card p-6">
                <h2 class="mb-4 text-lg font-semibold">{{ __('Currency') }}</h2>
                <form method="POST" action="{{ route('settings.currency') }}" class="flex flex-wrap gap-2">
                    @csrf @method('PUT')
                    @foreach ($currencies as $currency)
                        <button type="submit" name="currency" value="{{ $currency->value }}" class="btn {{ $user->currency === $currency ? 'btn-primary' : 'btn-secondary' }}">{{ $currency->value }}</button>
                    @endforeach
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
