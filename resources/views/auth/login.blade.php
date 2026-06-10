@extends('layouts.guest')

@section('title', __('Login'))

@section('content')
<div class="flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="mb-8 flex items-center justify-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-primary-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            </div>
            <span class="text-3xl font-bold">CRMPlus</span>
        </div>

        <div class="card p-6 shadow-lg">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold">{{ __('Welcome back') }}</h1>
                <p class="text-sm text-muted-foreground">{{ __('Sign in to your account to continue') }}</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input" placeholder="{{ __('Enter your email') }}">
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label class="text-sm font-medium">{{ __('Password') }}</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-primary hover:underline">{{ __('Forgot?') }}</a>
                    </div>
                    <input type="password" name="password" required class="input" placeholder="{{ __('Enter your password') }}">
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="rounded border-border">
                    {{ __('Remember me') }}
                </label>
                <button type="submit" class="btn btn-primary w-full">{{ __('Login') }}</button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-border"></div></div>
                <div class="relative flex justify-center text-xs uppercase"><span class="bg-card px-2 text-muted-foreground">{{ __('Or') }}</span></div>
            </div>
            <a href="{{ route('register') }}" class="btn btn-secondary w-full">{{ __('Create New Account') }}</a>
        </div>
    </div>
</div>
@endsection
