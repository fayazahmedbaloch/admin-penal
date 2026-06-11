<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\LabelPrintService;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function __construct(protected LabelPrintService $labelPrintService) {}

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $label = $this->labelPrintService->generateLabel($order);
        $thermalFormat = $this->labelPrintService->getThermalFormat($order);

        return view('admin.orders.label', compact('order', 'label', 'thermalFormat'));
    }
}
