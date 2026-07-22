<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics
     */
    public function index(Request $request)
    {
        try {
            $preset = $request->input('preset', 'all');
            $startDate = null;
            $endDate = null;

            if ($preset === 'today') {
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
            } elseif ($preset === 'yesterday') {
                $startDate = Carbon::yesterday();
                $endDate = Carbon::yesterday()->endOfDay();
            } elseif ($preset === 'this_week') {
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
            } elseif ($preset === 'this_month') {
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
            } elseif ($preset === 'last_30_days') {
                $startDate = Carbon::now()->subDays(30)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
            } elseif ($preset === 'this_year') {
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
            } elseif ($preset === 'custom') {
                if ($request->filled('start_date')) {
                    $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
                }
                if ($request->filled('end_date')) {
                    $endDate = Carbon::parse($request->input('end_date'))->endOfDay();
                }
            }

            // Base queries
            $purchaseQuery = Purchase::query();
            $saleQuery = Sale::query();

            // Apply date filters
            if ($startDate) {
                $purchaseQuery->where('created_at', '>=', $startDate);
                $saleQuery->where('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $purchaseQuery->where('created_at', '<=', $endDate);
                $saleQuery->where('created_at', '<=', $endDate);
            }

            // Get dashboard statistics
            $stats = [
                'total_purchase_amount' => (float) $purchaseQuery->sum('purchase_price'),
                'total_selling_amount' => (float) $saleQuery->sum('sell_price'),
                'total_mobile_selling_count' => $saleQuery->count(),
                'total_purchase_count' => $purchaseQuery->count(),
                'current_stock' => $this->calculateCurrentStock($startDate, $endDate),
                'monthly_overview' => $this->getMonthlyOverview($startDate, $endDate),
            ];

            return view('dashboard.index', compact('stats', 'preset', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to load dashboard data: ' . $e->getMessage()]);
        }
    }

    /**
     * Get monthly purchase and sales totals for the last 6 months
     */
    private function getMonthlyOverview($startDate = null, $endDate = null): array
    {
        $labels = [];
        $purchases = [];
        $sales = [];

        // Reference date is the end date of the filter, or now
        $referenceDate = $endDate ?: now();

        for ($i = 5; $i >= 0; $i--) {
            $date = (clone $referenceDate)->subMonths($i);
            $labels[] = $date->format('M Y');

            $purchases[] = (float) Purchase::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('purchase_price');

            $sales[] = (float) Sale::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('sell_price');
        }

        return [
            'labels' => $labels,
            'purchases' => $purchases,
            'sales' => $sales,
        ];
    }

    /**
     * Calculate current stock status
     */
    private function calculateCurrentStock($startDate = null, $endDate = null): array
    {
        try {
            // Get ALL purchases and sales grouped by mobile model (to calculate absolute current stock)
            $allPurchases = Purchase::selectRaw('mobile_model, COUNT(*) as purchase_count')
                ->groupBy('mobile_model')
                ->get()
                ->keyBy('mobile_model');

            $allSales = Sale::selectRaw('mobile_model, COUNT(*) as sale_count')
                ->groupBy('mobile_model')
                ->get()
                ->keyBy('mobile_model');

            // Get FILTERED purchases and sales for the columns
            $purchaseQuery = Purchase::selectRaw('mobile_model, COUNT(*) as purchase_count, SUM(purchase_price) as total_purchase_amount')
                ->groupBy('mobile_model');

            $saleQuery = Sale::selectRaw('mobile_model, COUNT(*) as sale_count, SUM(sell_price) as total_sale_amount')
                ->groupBy('mobile_model');

            if ($startDate) {
                $purchaseQuery->where('created_at', '>=', $startDate);
                $saleQuery->where('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $purchaseQuery->where('created_at', '<=', $endDate);
                $saleQuery->where('created_at', '<=', $endDate);
            }

            $filteredPurchases = $purchaseQuery->get()->keyBy('mobile_model');
            $filteredSales = $saleQuery->get()->keyBy('mobile_model');

            $stock = [];

            // We iterate over all models that exist either in absolute terms or in the filtered list
            $allModels = $allPurchases->keys()
                ->merge($allSales->keys())
                ->merge($filteredPurchases->keys())
                ->merge($filteredSales->keys())
                ->unique();

            foreach ($allModels as $model) {
                // Absolute stock calculation
                $absPurchaseCount = $allPurchases->get($model)?->purchase_count ?? 0;
                $absSaleCount = $allSales->get($model)?->sale_count ?? 0;
                $currentStockCount = max(0, $absPurchaseCount - $absSaleCount);

                // Filtered counts/amounts
                $filteredPurchase = $filteredPurchases->get($model);
                $filteredSale = $filteredSales->get($model);

                $stock[] = [
                    'model' => $model,
                    'purchase_count' => $filteredPurchase?->purchase_count ?? 0,
                    'sale_count' => $filteredSale?->sale_count ?? 0,
                    'stock_count' => $currentStockCount,
                    'total_purchase_amount' => $filteredPurchase?->total_purchase_amount ?? 0,
                    'total_sale_amount' => $filteredSale?->total_sale_amount ?? 0,
                ];
            }

            return $stock;
        } catch (\Exception $e) {
            return [];
        }
    }
}
