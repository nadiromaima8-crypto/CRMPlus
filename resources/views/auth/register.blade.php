@extends('layouts.guest')

@section('title', __('Register'))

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
                <h1 class="text-2xl font-bold">{{ __('Create an account') }}</h1>
                <p class="text-sm text-muted-foreground">{{ __('Choose your role and start managing your CRM') }}</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium">{{ __('Role') }}</label>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($roles as $role)
                            <label class="flex cursor-pointer items-center gap-2 rounded-md border border-border p-3 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                <input type="radio" name="role" value="{{ $role->value }}" @checked(old('role', 'user') === $role->value) required class="rounded-full">
                                <span class="text-sm font-medium">{{ __($role->label()) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Password') }}</label>
                    <input type="password" name="password" required class="input" minlength="8">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('Confirm Password') }}</label>
                    <input type="password" name="password_confirmation" required class="input">
                </div>
                <button type="submit" class="btn btn-primary w-full">{{ __('Create Account') }}</button>
            </form>
            <p class="mt-4 text-center text-sm">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="font-medium text-primary hover:underline">{{ __('Sign In') }}</a></p>
        </div>
    </div>
</div>
@endsection
