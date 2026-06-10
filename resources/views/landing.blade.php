@extends('layouts.guest')

@section('title', __('Welcome'))

@section('content')
<div class="min-h-screen bg-gradient-to-br from-background via-background to-accent">
    <header class="sticky top-0 z-40 border-b border-border/30 bg-background/70 backdrop-blur-md">
        <nav class="flex w-full items-center px-6 py-6 sm:px-10 lg:px-16">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-primary-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                </div>
                <span class="text-3xl font-extrabold tracking-tight">CRMPlus</span>
            </div>
            <div class="flex-1"></div>
            <a href="{{ route('login') }}" class="rounded-xl bg-primary px-8 py-3 text-base font-semibold text-primary-foreground shadow-md transition hover:bg-primary/90">{{ __('Sign In') }}</a>
        </nav>
    </header>

    <section class="relative overflow-hidden px-6 py-20 sm:px-10 lg:px-16">
        <div class="mx-auto max-w-4xl text-center">
            <h1 class="text-4xl font-bold tracking-tight sm:text-6xl">{{ __('Manage your business relationships with confidence') }}</h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-muted-foreground">{{ __('CRMPlus helps you track clients, nurture leads, close deals, and stay on top of every task — all in one beautiful workspace.') }}</p>
            <div class="mt-10 flex justify-center gap-4">
                <a href="{{ route('register') }}" class="btn btn-primary px-8 py-3 text-base">{{ __('Get Started Free') }}</a>
                <a href="{{ route('login') }}" class="btn btn-secondary px-8 py-3 text-base">{{ __('Sign In') }}</a>
            </div>
        </div>
    </section>

    <section class="px-6 pb-20 sm:px-10 lg:px-16">
        <div class="mx-auto grid max-w-6xl gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Client Management', 'Organize and track all your clients in one centralized hub'],
                ['Sales Pipeline', 'Visualize and manage your deals through every stage'],
                ['Task Automation', 'Automate workflows and never miss important follow-ups'],
                ['Enterprise Security', 'Bank-grade encryption and compliance standards'],
                ['Advanced Analytics', 'Real-time insights to drive business decisions'],
                ['Mobile Ready', 'Access your CRM anytime, anywhere on any device'],
            ] as $feature)
                <div class="card p-6 transition hover:shadow-md">
                    <h3 class="text-lg font-semibold">{{ __($feature[0]) }}</h3>
                    <p class="mt-2 text-sm text-muted-foreground">{{ __($feature[1]) }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
