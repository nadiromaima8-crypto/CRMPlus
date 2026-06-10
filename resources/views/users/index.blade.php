@extends('layouts.app')

@section('title', __('Users'))

@section('content')
<div class="space-y-4">
    <div class="page-header">
        <h1>{{ __('Users') }}</h1>
        <p>{{ __('Manage user accounts and roles') }}</p>
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-border bg-muted/50">
                    <tr>
                        <th class="table-th">{{ __('Name') }}</th>
                        <th class="table-th">{{ __('Email') }}</th>
                        <th class="table-th">{{ __('Role') }}</th>
                        <th class="table-th">{{ __('Joined') }}</th>
                        <th class="table-th text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($users as $user)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="table-td font-medium">{{ $user->name }}</td>
                            <td class="table-td text-muted-foreground">{{ $user->email }}</td>
                            <td class="table-td">
                                @if ($user->id === auth()->id())
                                    <span class="badge bg-primary/10 text-primary">{{ __($user->role->label()) }}</span>
                                @else
                                    <form method="POST" action="{{ route('users.update', $user) }}" class="inline-flex items-center gap-2">
                                        @csrf @method('PUT')
                                        <select name="role" onchange="this.form.submit()" class="input py-1 text-xs">
                                            @foreach (\App\Enums\UserRole::cases() as $role)
                                                <option value="{{ $role->value }}" @selected($user->role === $role)>{{ __($role->label()) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="table-td text-muted-foreground">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="table-td text-right">
                                @if ($user->id !== auth()->id())
                                    @include('partials.row-actions', [
                                        'deleteUrl' => route('users.destroy', $user),
                                        'deleteTitle' => 'Delete User',
                                        'deleteMessage' => 'Are you sure you want to delete this user?',
                                    ])
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-border px-4 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
