<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\LabelPrintService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function download(Order $order): Response
    {
        $this->authorize('view', $order);

        $label = $this->labelPrintService->generateLabel($order);

        $pdf = Pdf::loadView('admin.orders.label-pdf', compact('order', 'label'))
            ->setPaper('a4', 'portrait')
            ->setOption('margin-top', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10)
            ->setOption('margin-right', 10);

        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }
}
