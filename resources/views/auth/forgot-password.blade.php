@extends('layouts.guest')

@section('title', __('Forgot Password'))

@section('content')
<div class="flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="card p-6 shadow-lg">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold">{{ __('Reset password') }}</h1>
                <p class="text-sm text-muted-foreground">{{ __('Enter your email to receive a reset link') }}</p>
            </div>
            @include('partials.flash')
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input">
                </div>
                <button type="submit" class="btn btn-primary w-full">{{ __('Send Reset Link') }}</button>
            </form>
            <p class="mt-4 text-center text-sm"><a href="{{ route('login') }}" class="text-primary hover:underline">{{ __('Back to login') }}</a></p>
        </div>
    </div>
</div>
@endsection
