<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesReportController extends Controller
{
    /**
     * Menampilkan halaman laporan penjualan.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        $query = Order::query()
            ->whereBetween('created_at', [
                Carbon::parse($dateFrom)->startOfDay(),
                Carbon::parse($dateTo)->endOfDay(),
            ]);

        $totalOrders = (clone $query)->count();

        $paidOrders = (clone $query)
            ->where('payment_status', 'paid');

        $totalPaidOrders = (clone $paidOrders)->count();

        $revenue = (clone $paidOrders)->sum('total');

        $pendingOrders = (clone $query)
            ->where('status', 'pending')
            ->count();

        $orders = (clone $query)
            ->with('user')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.sales-reports.index', compact(
            'dateFrom',
            'dateTo',
            'totalOrders',
            'totalPaidOrders',
            'revenue',
            'pendingOrders',
            'orders'
        ));
    }

    /**
     * Mengunduh laporan penjualan dalam format PDF.
     */
    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        $startDate = Carbon::parse($dateFrom)->startOfDay();
        $endDate = Carbon::parse($dateTo)->endOfDay();

        // Ambil semua pesanan pada periode yang dipilih,
        // termasuk seluruh item produk dalam setiap pesanan.
        $orders = Order::with('items')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $totalOrders = $orders->count();

        $paidOrders = $orders->where('payment_status', 'paid');

        $totalPaidOrders = $paidOrders->count();

        $revenue = $paidOrders->sum(
            fn ($order) => (float) $order->total
        );

        $pdf = Pdf::loadView(
            'admin.sales-reports.pdf',
            compact(
                'orders',
                'dateFrom',
                'dateTo',
                'totalOrders',
                'totalPaidOrders',
                'revenue'
            )
        );

        $pdf->setPaper('a4', 'landscape');

        $fileName = 'laporan-penjualan-'
            . $dateFrom . '-'
            . $dateTo . '.pdf';

        return $pdf->download($fileName);
    }
}