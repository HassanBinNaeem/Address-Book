<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\ProductsExport;
use App\Exports\TopBuyersExport;
use Maatwebsite\Excel\Facades\Excel;

class SalesController extends Controller
{
    public function index()
    {
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);

        $data = $this->fetchSalesData($startDate, $endDate);
        $data['activePage'] = 'overview';

        return view('admin.overview', $data);
    }

    public function topProducts()
    {
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);

        $data = $this->fetchSalesData($startDate, $endDate);
        $data['activePage'] = 'products';

        // Extract top 10 product IDs for highlighting (safe for both collections and arrays)
        $data['topProductIds'] = collect($data['topProducts'])->sortByDesc('total_revenue')->take(10)->pluck('id')->toArray();

        return view('admin.products', $data);
    }

    public function topBuyers()
    {
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(30);

        $data = $this->fetchSalesData($startDate, $endDate);
        $data['activePage'] = 'buyers';

        // Extract top 10 buyer IDs for highlighting
        $data['topBuyerIds'] = collect($data['topBuyers'])
                              ->sortByDesc('total_spent')
                              ->take(10)
                              ->pluck('id')
                              ->toArray();

        return view('admin.buyers', $data);
    }

    public function filter(Request $request)
    {
        $range = $request->input('range', '30days');

        $endDate = Carbon::now();
        $startDate = match ($range) {
            '7days' => Carbon::now()->subDays(7),
            '90days' => Carbon::now()->subDays(90),
            'year' => Carbon::now()->subYear(),
            default => Carbon::now()->subDays(30),
        };

        $data = $this->fetchSalesData($startDate, $endDate);

        return response()->json($data);
    }

    private function fetchSalesData($startDate, $endDate)
    {
        $totalSales = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total');

        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();

        $salesData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topBuyers = User::select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id) as orders_count'),
                DB::raw('SUM(orders.total) as total_spent'),
                DB::raw('AVG(orders.total) as avg_order_value')
            )
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', 'completed')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_spent')
            ->get();

        $topProducts = OrderItem::select(
                'products.id',
                'products.ProductName as product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', 'completed')
            ->groupBy('products.id', 'products.ProductName')
            ->orderByDesc('total_revenue')
            ->get();

        return [
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'totalSales' => $totalSales,
            'totalOrders' => $totalOrders,
            'salesData' => $salesData,
            'topBuyers' => $topBuyers,
            'topProducts' => $topProducts,
            'timeRanges' => [
                '7days' => Carbon::now()->subDays(7),
                '30days' => Carbon::now()->subDays(30),
                '90days' => Carbon::now()->subDays(90),
                'year' => Carbon::now()->subYear()
            ]
        ];
    }
    public function export()
{
    // Get the same date range as used in topProducts()
    $endDate = Carbon::now();
    $startDate = Carbon::now()->subDays(30);

    // Fetch the top products using the same logic
    $products = OrderItem::select(
            'products.id',
            'products.ProductName as product_name',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.total) as total_revenue')
        )
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.order_id', '=', 'orders.id')
        ->whereBetween('orders.created_at', [$startDate, $endDate])
        ->where('orders.status', 'completed')
        ->groupBy('products.id', 'products.ProductName')
        ->orderByDesc('total_revenue')
        ->get();

    // Pass the data to ProductsExport
    return Excel::download(
        new ProductsExport($products),
        'product-performance.xlsx'
    );
}
public function exportBuyers()
{
    // Get the same date range as used in topBuyers()
    $endDate = Carbon::now();
    $startDate = Carbon::now()->subDays(30);

    // Fetch the top buyers using the same logic
    $buyers = User::select(
            'users.id',
            'users.name',
            'users.email',
            'users.created_at',
            DB::raw('COUNT(orders.id) as orders_count'),
            DB::raw('SUM(orders.total) as total_spent'),
            DB::raw('AVG(orders.total) as avg_order_value')
        )
        ->join('orders', 'users.id', '=', 'orders.user_id')
        ->whereBetween('orders.created_at', [$startDate, $endDate])
        ->where('orders.status', 'completed')
        ->groupBy('users.id', 'users.name', 'users.email', 'users.created_at')
        ->orderByDesc('total_spent')
        ->get();

    // Pass the data to TopBuyersExport
    return Excel::download(
        new TopBuyersExport($buyers),
        'top-buyers-performance.xlsx'
    );
}
}