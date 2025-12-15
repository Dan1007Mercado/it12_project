<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use App\Models\Order;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Show the dashboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Sales period filter
        $salesPeriod = $request->input('sales_period', 'today');
        
        // Calculate sales based on period
        $salesQuery = Order::where('order_status', 'completed');
        
        if ($salesPeriod === 'today') {
            $salesQuery->whereDate('created_at', Carbon::today());
        } elseif ($salesPeriod === 'week') {
            $salesQuery->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($salesPeriod === 'month') {
            $salesQuery->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
        }
        
        $sales = $salesQuery->sum('total_amount');
        $ordersCount = $salesQuery->count();
        
        // For comparison (previous period)
        $previousSalesQuery = Order::where('order_status', 'completed');
        if ($salesPeriod === 'today') {
            $previousSalesQuery->whereDate('created_at', Carbon::yesterday());
        } elseif ($salesPeriod === 'week') {
            $previousSalesQuery->whereBetween('created_at', [
                Carbon::now()->subWeek()->startOfWeek(), 
                Carbon::now()->subWeek()->endOfWeek()
            ]);
        } elseif ($salesPeriod === 'month') {
            $previousSalesQuery->whereMonth('created_at', Carbon::now()->subMonth()->month)
                              ->whereYear('created_at', Carbon::now()->subMonth()->year);
        }
        $previousSales = $previousSalesQuery->sum('total_amount');
        
        $pendingDeliveries = Order::where('is_delivery', true)
            ->where('order_status', 'pending')
            ->count();
        $totalCustomers = 45;
        
        // Fetch delivery notifications (pending deliveries)
        $query = Order::where('is_delivery', true)
            ->where('order_status', 'pending')
            ->with(['customer', 'deliveryPerson'])
            ->orderBy('created_at', 'desc');
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Period filter
        $orderPeriod = $request->input('order_period', 'today');
        if ($orderPeriod === 'today') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($orderPeriod === 'week') {
            $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($orderPeriod === 'month') {
            $query->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
        }
        
        // Paginate delivery notifications
        $perPage = in_array($request->input('per_page', 10), [10, 25, 50]) ? $request->input('per_page', 10) : 10;
        $deliveryNotifications = $query->paginate($perPage)->withQueryString();
        
        // Build links for sales data
        $reportPeriod = $salesPeriod === 'today' ? 'daily' : ($salesPeriod === 'week' ? 'weekly' : 'monthly');
        $salesReportLink = route('reports.sales', ['period' => $reportPeriod]);
        
        // Build orders link with date filter
        $ordersLink = route('orders.index');
        if ($salesPeriod === 'today') {
            $ordersLink = route('orders.index', ['date' => Carbon::today()->format('Y-m-d')]);
        } elseif ($salesPeriod === 'week') {
            $ordersLink = route('orders.index', [
                'start_date' => Carbon::now()->startOfWeek()->format('Y-m-d'),
                'end_date' => Carbon::now()->endOfWeek()->format('Y-m-d')
            ]);
        } elseif ($salesPeriod === 'month') {
            $ordersLink = route('orders.index', [
                'start_date' => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'end_date' => Carbon::now()->endOfMonth()->format('Y-m-d')
            ]);
        }
        
        $showSalesData = true;
        
        return view('dashboard', compact(
            'sales',
            'ordersCount',
            'previousSales',
            'salesPeriod',
            'salesReportLink',
            'ordersLink',
            'pendingDeliveries', 
            'totalCustomers',
            'deliveryNotifications',
            'orderPeriod',
            'perPage',
            'showSalesData'
        ));
    }
}