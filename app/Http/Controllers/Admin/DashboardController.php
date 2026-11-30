<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockMovement;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Sales\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Get real stats
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'low_stock' => Stock::whereColumn('quantity', '<=', 'products.min_stock_level')
                ->join('products', 'stocks.product_id', '=', 'products.id')
                ->count(),
            'inventory_value' => DB::table('stocks')
                ->join('products', 'stocks.product_id', '=', 'products.id')
                ->sum(DB::raw('stocks.quantity * products.cost_price')),
            'pending_purchase_orders' => PurchaseOrder::where('status', 'pending')->count(),
        ];

        // Get recent inventory movements
        $recentMovements = StockMovement::with(['product', 'warehouse'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($movement) {
                return [
                    'id' => $movement->id,
                    'product' => $movement->product?->name,
                    'warehouse' => $movement->warehouse?->name,
                    'quantity' => $movement->quantity,
                    'type' => $movement->type,
                    'created_at' => $movement->created_at->diffForHumans(),
                ];
            });

        // Get recent activity
        $recentActivity = ActivityLog::with('user')
            ->when(! auth()->user()->isSuperAdmin(), function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->latest()
            ->take(8)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'user' => $activity->user?->name ?? 'System',
                    'description' => $activity->description,
                    'event' => $activity->event,
                    'subject_type' => class_basename($activity->subject_type ?? ''),
                    'subject_id' => $activity->subject_id,
                    'created_at' => $activity->created_at->diffForHumans(),
                ];
            });

        return Inertia::render('Admin/Pages/Dashboard', [
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'recentMovements' => $recentMovements,
        ]);
    }

    public function generateReport()
    {
        $filename = 'daily-report-'.date('Y-m-d').'.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Metric', 'Value', 'Description'];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Metric', 'Value', 'Description']);

            // Users
            fputcsv($file, ['Total Users', User::count(), 'Registered users in the system']);

            // Products
            fputcsv($file, ['Total Products', Product::count(), 'Active SKUs']);

            // Low Stock
            $lowStock = Stock::whereColumn('quantity', '<=', 'products.min_stock_level')
                ->join('products', 'stocks.product_id', '=', 'products.id')
                ->count();
            fputcsv($file, ['Low Stock Items', $lowStock, 'Products needing restocking']);

            // Inventory Value
            $value = DB::table('stocks')
                ->join('products', 'stocks.product_id', '=', 'products.id')
                ->sum(DB::raw('stocks.quantity * products.cost_price'));
            fputcsv($file, ['Inventory Value', number_format($value, 2), 'Total cost value of stock']);

            // Pending Orders
            $pending = PurchaseOrder::where('status', 'pending')->count();
            fputcsv($file, ['Pending POs', $pending, 'Purchase orders awaiting approval']);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
