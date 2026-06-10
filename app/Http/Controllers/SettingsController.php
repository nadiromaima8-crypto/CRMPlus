<?php

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('settings.index', [
            'user' => auth()->user(),
            'currencies' => Currency::cases(),
        ]);
    }

    public function updateProfile(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        unset($data['avatar']);
        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        auth()->user()->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->canManageSettings(), 403);

        auth()->user()->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'push_notifications' => $request->boolean('push_notifications'),
            'weekly_reports' => $request->boolean('weekly_reports'),
            'deal_updates' => $request->boolean('deal_updates'),
            'task_reminders' => $request->boolean('task_reminders'),
        ]);

        return back()->with('success', 'Notification preferences updated.');
    }

    public function updateTheme(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->canManageSettings(), 403);

        $request->validate(['theme' => ['required', 'in:light,dark,system']]);
        auth()->user()->update(['theme' => $request->theme]);

        return back()->with('success', 'Theme updated.');
    }

    public function updateCurrency(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->canManageSettings(), 403);

        $request->validate(['currency' => ['required', 'in:USD,EUR,MAD']]);
        auth()->user()->update(['currency' => $request->currency]);

        return back()->with('success', 'Currency preference saved.');
    }

    public function updateLocale(Request $request): RedirectResponse
    {
        $request->validate(['locale' => ['required', 'in:fr,en,ar,es']]);
        $locale = $request->locale;

        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }

        session(['locale' => $locale]);

        return back()->with('success', 'Language updated.');
    }
}
