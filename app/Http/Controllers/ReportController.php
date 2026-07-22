<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Show purchase report
     */
    public function purchaseReport(Request $request)
    {
        try {
            $query = Purchase::query();

            // Filter by date range
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Filter by customer name
            if ($request->filled('customer_name')) {
                $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
            }

            // Filter by mobile model
            if ($request->filled('mobile_model')) {
                $query->where('mobile_model', 'like', '%' . $request->mobile_model . '%');
            }

            $purchases = $query->orderBy('created_at', 'desc')->paginate(15);

            // Calculate totals
            $totalAmount = $purchases->sum('purchase_price');
            $totalCount = $purchases->total();

            if ($request->has('download') && $request->download === 'pdf') {
                return $this->downloadPurchaseReport($purchases->items(), $totalAmount, $totalCount);
            }

            return view('reports.purchase', compact('purchases', 'totalAmount', 'totalCount'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to generate purchase report: ' . $e->getMessage()]);
        }
    }

    /**
     * Show sales report
     */
    public function salesReport(Request $request)
    {
        try {
            $query = Sale::query();

            // Filter by date range
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Filter by customer name
            if ($request->filled('customer_name')) {
                $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
            }

            // Filter by mobile model
            if ($request->filled('mobile_model')) {
                $query->where('mobile_model', 'like', '%' . $request->mobile_model . '%');
            }

            $sales = $query->orderBy('created_at', 'desc')->paginate(15);

            // Calculate totals
            $totalAmount = $sales->sum('sell_price');
            $totalCount = $sales->total();

            if ($request->has('download') && $request->download === 'pdf') {
                return $this->downloadSalesReport($sales->items(), $totalAmount, $totalCount);
            }

            return view('reports.sales', compact('sales', 'totalAmount', 'totalCount'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to generate sales report: ' . $e->getMessage()]);
        }
    }

    /**
     * Download purchase report as PDF
     */
    private function downloadPurchaseReport($purchases, $totalAmount, $totalCount)
    {
        $pdf = PDF::loadView('reports.purchase_pdf', compact('purchases', 'totalAmount', 'totalCount'));

        return $pdf->download('purchase_report_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Download sales report as PDF
     */
    private function downloadSalesReport($sales, $totalAmount, $totalCount)
    {
        $pdf = PDF::loadView('reports.sales_pdf', compact('sales', 'totalAmount', 'totalCount'));

        return $pdf->download('sales_report_' . date('Y-m-d') . '.pdf');
    }
}
