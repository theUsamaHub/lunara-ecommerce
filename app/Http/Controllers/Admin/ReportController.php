<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');

        $startDate = match ($period) {
            'daily' => now()->startOfDay(),
            'weekly' => now()->startOfWeek(),
            'monthly' => now()->startOfMonth(),
            'yearly' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };

        // Sales data
        $salesData = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('date')
            ->get();

        // Top products
        $topProducts = Product::withCount(['orderItems' => function ($q) use ($startDate) {
            $q->whereHas('order', function ($q2) use ($startDate) {
                $q2->where('payment_status', 'paid')
                   ->where('created_at', '>=', $startDate);
            });
        }])
        ->orderByDesc('order_items_count')
        ->limit(10)
        ->get();

        // Top customers
        $topCustomers = User::withCount(['orders' => function ($q) use ($startDate) {
            $q->where('payment_status', 'paid')
              ->where('created_at', '>=', $startDate);
        }])
        ->withSum(['orders' => function ($q) use ($startDate) {
            $q->where('payment_status', 'paid')
              ->where('created_at', '>=', $startDate);
        }], 'total')
        ->orderByDesc('orders_count')
        ->limit(10)
        ->get();

        // Summary stats
        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')
                ->where('created_at', '>=', $startDate)
                ->sum('total'),
            'total_orders' => Order::where('created_at', '>=', $startDate)->count(),
            'avg_order_value' => Order::where('payment_status', 'paid')
                ->where('created_at', '>=', $startDate)
                ->avg('total'),
            'total_customers' => User::where('role', 'customer')
                ->where('created_at', '>=', $startDate)
                ->count(),
        ];

        // Low stock products
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'salesData',
            'topProducts',
            'topCustomers',
            'stats',
            'lowStockProducts',
            'period'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'orders');
        $format = $request->get('format', 'csv');

        $data = match ($type) {
            'orders' => Order::with('user', 'items')
                ->where('created_at', '>=', now()->subMonth())
                ->get()
                ->map(fn ($order) => [
                    'Order #' => $order->order_number,
                    'Customer' => $order->user->name ?? 'Guest',
                    'Date' => $order->created_at->format('Y-m-d'),
                    'Total' => $order->total,
                    'Status' => $order->status,
                ]),
            'products' => Product::withCount('orderItems')
                ->get()
                ->map(fn ($product) => [
                    'Name' => $product->name,
                    'SKU' => $product->sku,
                    'Price' => $product->price,
                    'Stock' => $product->stock,
                    'Orders' => $product->order_items_count,
                ]),
            default => collect(),
        };

        if ($format === 'csv') {
            return $this->exportCsv($data, $type);
        }

        return back()->with('error', 'Export format not supported');
    }

    protected function exportCsv($data, $type)
    {
        $filename = "{$type}_export_" . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');

            if ($data->count() > 0) {
                fputcsv($file, array_keys($data->first()));

                foreach ($data as $row) {
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
