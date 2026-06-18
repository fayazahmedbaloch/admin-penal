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

        // Use an 80mm wide paper for receipt PDF so the view's @page CSS applies.
        // DomPDF accepts custom paper size as an array of points. 80mm ≈ 226.77pt.
        // Dompdf expects a 4-element array [x0, y0, x1, y1] when passing custom sizes.
        // Use [0, 0, width, height] where width is ~80mm in points (226.77pt).
        $pdf = Pdf::loadView('admin.orders.label-pdf', compact('order', 'label'))
            ->setPaper([0, 0, 226.77, 1000])
            ->setOption('margin-top', 4)
            ->setOption('margin-bottom', 4)
            ->setOption('margin-left', 4)
            ->setOption('margin-right', 4);

        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }
}
