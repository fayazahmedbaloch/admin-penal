<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsTemplate;
use App\Models\SmsLog;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SmsTemplateController extends Controller
{
    public function index(): View
    {
        $templates = SmsTemplate::latest()->paginate(15);
        return view('admin.sms.templates.index', compact('templates'));
    }

    public function edit(SmsTemplate $template): View
    {
        return view('admin.sms.templates.edit', compact('template'));
    }

    public function update(Request $request, SmsTemplate $template): RedirectResponse
    {
        $this->authorize('update', $template);

        $request->validate([
            'message' => 'required|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $template->update($request->validated());

        return redirect()->route('admin.sms-templates.index')
            ->with('success', 'Template updated successfully');
    }

    public function toggleActive(SmsTemplate $template): RedirectResponse
    {
        $this->authorize('update', $template);

        $template->update(['is_active' => !$template->is_active]);

        $message = $template->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Template {$message}");
    }
}
