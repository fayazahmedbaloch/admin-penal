<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $settings = $request->session()->get('admin_settings', [
            'support_email' => config('mail.from.address', 'support@example.com'),
            'support_phone' => '',
            'timezone' => config('app.timezone', 'UTC'),
            'notify_new_orders' => true,
            'notify_production_updates' => true,
        ]);

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'support_email' => 'nullable|email',
            'support_phone' => 'nullable|string|max:20',
            'timezone' => 'nullable|string|max:50',
            'notify_new_orders' => 'sometimes|boolean',
            'notify_production_updates' => 'sometimes|boolean',
        ]);

        $request->session()->put('admin_settings', [
            'support_email' => $request->input('support_email'),
            'support_phone' => $request->input('support_phone'),
            'timezone' => $request->input('timezone'),
            'notify_new_orders' => $request->boolean('notify_new_orders'),
            'notify_production_updates' => $request->boolean('notify_production_updates'),
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
}
