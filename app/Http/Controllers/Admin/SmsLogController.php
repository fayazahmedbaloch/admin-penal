<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsLog;
use Illuminate\View\View;
use Illuminate\Http\Request;

class SmsLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = SmsLog::with('order')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by event
        if ($request->filled('event_key')) {
            $query->where('event_key', $request->event_key);
        }

        // Search by phone or order number
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('phone_number', 'like', "%{$search}%")
                ->orWhereHas('order', function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%");
                });
        }

        $logs = $query->paginate(15);

        return view('admin.sms.logs.index', compact('logs'));
    }

    public function show(SmsLog $log): View
    {
        return view('admin.sms.logs.show', compact('log'));
    }
}
