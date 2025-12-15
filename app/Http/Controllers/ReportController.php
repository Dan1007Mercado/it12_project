<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\Customer;
use App\Models\User;

class ReportController extends Controller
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
     * Display the sales report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function salesReport(Request $request)
    {
        $reportPeriod = $request->period ?? 'custom';
        $granularity = $request->granularity ?? 'daily';
        $perPage = in_array($request->per_page, [10, 20, 50, 100]) ? $request->per_page : 20;
        
        // Calculate date range based on period
        if ($reportPeriod === 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($reportPeriod === 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek()->endOfDay();
        } elseif ($reportPeriod === 'monthly') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        } else {
            // Custom range
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->startOfMonth();
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Base query for orders in date range
        $baseQuery = Order::whereBetween('created_at', [$startDate, $endDate])
            ->with(['customer', 'user', 'deliveryPerson']);
        
        // Apply filters
        if ($request->filled('filter')) {
            $filter = $request->filter;
            if ($filter === 'paid') {
                $baseQuery->where('payment_status', 'paid');
            } elseif ($filter === 'unpaid') {
                $baseQuery->where('payment_status', 'unpaid');
            } elseif ($filter === 'delivery') {
                $baseQuery->where('is_delivery', true);
            } elseif ($filter === 'pickup') {
                $baseQuery->where('is_delivery', false);
            }
        }
        
        // Get paginated orders
        $orders = $baseQuery->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        
        // Calculate statistics from all orders in date range (without filters)
        $totalSales = (float) Order::whereBetween('created_at', [$startDate, $endDate])->sum('total_amount');
        $totalQuantity = (int) Order::whereBetween('created_at', [$startDate, $endDate])->sum('quantity');
        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        
        $paidOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')->count();
        $paidSales = (float) Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')->sum('total_amount');
        
        $unpaidOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'unpaid')->count();
        $unpaidSales = (float) Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'unpaid')->sum('total_amount');
        
        $deliveryOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_delivery', true)->count();
        $pickupOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_delivery', false)->count();
        
        // Generate chart data based on granularity
        $chartData = $this->generateSalesChartData($startDate, $endDate, $granularity);
        
        return view('reports.sales', compact(
            'orders', 
            'totalSales', 
            'totalQuantity', 
            'totalOrders',
            'paidOrders', 
            'paidSales', 
            'unpaidOrders', 
            'unpaidSales',
            'deliveryOrders',
            'pickupOrders', 
            'chartData',
            'startDate',
            'endDate',
            'reportPeriod',
            'granularity',
            'perPage'
        ));
    }
    
    /**
     * Generate chart data for sales report based on granularity.
     *
     * @param  Carbon  $startDate
     * @param  Carbon  $endDate
     * @param  string  $granularity
     * @return array
     */
    private function generateSalesChartData($startDate, $endDate, $granularity)
    {
        $labels = [];
        $sales = [];
        $quantities = [];
        
        if ($granularity === 'daily') {
            $current = $startDate->copy();
            while ($current <= $endDate) {
                $dayStart = $current->copy()->startOfDay();
                $dayEnd = $current->copy()->endOfDay();
                
                $dayOrders = Order::whereBetween('created_at', [$dayStart, $dayEnd])->get();
                
                $labels[] = $current->format('M d');
                $sales[] = $dayOrders->sum('total_amount');
                $quantities[] = $dayOrders->sum('quantity');
                
                $current->addDay();
            }
        } elseif ($granularity === 'weekly') {
            $current = $startDate->copy()->startOfWeek();
            while ($current <= $endDate) {
                $weekStart = $current->copy()->startOfWeek();
                $weekEnd = $current->copy()->endOfWeek();
                
                $weekOrders = Order::whereBetween('created_at', [$weekStart, $weekEnd])->get();
                
                $labels[] = 'Week of ' . $weekStart->format('M d');
                $sales[] = $weekOrders->sum('total_amount');
                $quantities[] = $weekOrders->sum('quantity');
                
                $current->addWeek();
            }
        } else { // monthly
            $current = $startDate->copy()->startOfMonth();
            while ($current <= $endDate) {
                $monthStart = $current->copy()->startOfMonth();
                $monthEnd = $current->copy()->endOfMonth();
                
                $monthOrders = Order::whereBetween('created_at', [$monthStart, $monthEnd])->get();
                
                $labels[] = $current->format('M Y');
                $sales[] = $monthOrders->sum('total_amount');
                $quantities[] = $monthOrders->sum('quantity');
                
                $current->addMonth();
            }
        }
        
        return [
            'labels' => $labels,
            'sales' => $sales,
            'quantities' => $quantities,
        ];
    }

    /**
     * Display the delivery report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function deliveryReport(Request $request)
    {
        $reportPeriod = $request->period ?? 'custom';
        $granularity = $request->granularity ?? 'daily';
        $perPage = in_array($request->per_page, [10, 20, 50, 100]) ? $request->per_page : 20;
        $filterStatus = $request->status ?? 'all';
        $filterDriver = $request->driver ?? 'all';
        
        // Calculate date range based on period
        if ($reportPeriod === 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($reportPeriod === 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek()->endOfDay();
        } elseif ($reportPeriod === 'monthly') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        } else {
            // Custom range
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->startOfMonth();
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Base query for delivery orders in date range
        $baseQuery = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['customer', 'deliveryPerson', 'user']);
        
        // Apply status filter
        if ($filterStatus !== 'all') {
            $baseQuery->where('order_status', $filterStatus);
        }
        
        // Apply driver filter
        if ($filterDriver !== 'all') {
            $baseQuery->where('delivery_user_id', $filterDriver);
        }
        
        // Get paginated deliveries
        $deliveries = $baseQuery->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        
        // Calculate statistics from all delivery orders in date range (without filters)
        $allDeliveriesQuery = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate]);
        
        $totalDeliveries = $allDeliveriesQuery->count();
        $totalDeliveryAmount = (float) $allDeliveriesQuery->sum('total_amount');
        $totalQuantity = (int) $allDeliveriesQuery->sum('quantity');
        
        $completedDeliveries = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('order_status', 'completed')
            ->count();
        
        $pendingDeliveries = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('order_status', 'pending')
            ->count();
        
        // Get all delivery orders for personnel stats
        $allDeliveries = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('deliveryPerson')
            ->get();
        
        // Calculate personnel stats
        $personnelStats = $this->calculatePersonnelStats($allDeliveries);
        
        // Get list of drivers (users who have been assigned deliveries or have delivery role)
        $driverIds = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('delivery_user_id')
            ->distinct()
            ->pluck('delivery_user_id');
        
        $drivers = User::whereIn('id', $driverIds)
            ->orWhere('role', 'delivery')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        // Generate chart data based on granularity
        $chartData = $this->generateDeliveryChartData($startDate, $endDate, $granularity);
        
        return view('reports.delivery', compact(
            'deliveries',
            'totalDeliveries',
            'totalDeliveryAmount',
            'completedDeliveries',
            'pendingDeliveries',
            'totalQuantity',
            'personnelStats',
            'startDate',
            'endDate',
            'reportPeriod',
            'granularity',
            'perPage',
            'filterStatus',
            'drivers',
            'filterDriver'
        ));
    }
    
    /**
     * Calculate personnel statistics for delivery report.
     *
     * @param  \Illuminate\Support\Collection  $deliveries
     * @return \Illuminate\Support\Collection
     */
    private function calculatePersonnelStats($deliveries)
    {
        $stats = [];
        
        foreach ($deliveries as $delivery) {
            $driverId = $delivery->delivery_user_id;
            
            if (!$driverId) {
                continue; // Skip deliveries without assigned driver
            }
            
            if (!isset($stats[$driverId])) {
                $stats[$driverId] = [
                    'id' => $driverId,
                    'name' => $delivery->deliveryPerson ? $delivery->deliveryPerson->name : 'Unknown',
                    'total_deliveries' => 0,
                    'completed_deliveries' => 0,
                    'total_quantity' => 0,
                ];
            }
            
            $stats[$driverId]['total_deliveries']++;
            $stats[$driverId]['total_quantity'] += $delivery->quantity;
            
            if ($delivery->order_status === 'completed') {
                $stats[$driverId]['completed_deliveries']++;
            }
        }
        
        return collect($stats)->map(function($stat) {
            return (object) $stat;
        })->values();
    }
    
    /**
     * Generate chart data for delivery report based on granularity.
     *
     * @param  Carbon  $startDate
     * @param  Carbon  $endDate
     * @param  string  $granularity
     * @return array
     */
    private function generateDeliveryChartData($startDate, $endDate, $granularity)
    {
        $labels = [];
        $deliveries = [];
        $amounts = [];
        
        if ($granularity === 'daily') {
            $current = $startDate->copy();
            while ($current <= $endDate) {
                $dayStart = $current->copy()->startOfDay();
                $dayEnd = $current->copy()->endOfDay();
                
                $dayDeliveries = Order::where('is_delivery', true)
                    ->whereBetween('created_at', [$dayStart, $dayEnd])
                    ->get();
                
                $labels[] = $current->format('M d');
                $deliveries[] = $dayDeliveries->count();
                $amounts[] = (float) $dayDeliveries->sum('total_amount');
                
                $current->addDay();
            }
        } elseif ($granularity === 'weekly') {
            $current = $startDate->copy()->startOfWeek();
            while ($current <= $endDate) {
                $weekStart = $current->copy()->startOfWeek();
                $weekEnd = $current->copy()->endOfWeek();
                
                $weekDeliveries = Order::where('is_delivery', true)
                    ->whereBetween('created_at', [$weekStart, $weekEnd])
                    ->get();
                
                $labels[] = 'Week of ' . $weekStart->format('M d');
                $deliveries[] = $weekDeliveries->count();
                $amounts[] = (float) $weekDeliveries->sum('total_amount');
                
                $current->addWeek();
            }
        } else { // monthly
            $current = $startDate->copy()->startOfMonth();
            while ($current <= $endDate) {
                $monthStart = $current->copy()->startOfMonth();
                $monthEnd = $current->copy()->endOfMonth();
                
                $monthDeliveries = Order::where('is_delivery', true)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->get();
                
                $labels[] = $current->format('M Y');
                $deliveries[] = $monthDeliveries->count();
                $amounts[] = (float) $monthDeliveries->sum('total_amount');
                
                $current->addMonth();
            }
        }
        
        return [
            'labels' => $labels,
            'deliveries' => $deliveries,
            'amounts' => $amounts,
        ];
    }

    /**
     * Display the customer report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function customerReport(Request $request)
    {
        $reportPeriod = $request->period ?? 'custom';
        $perPage = in_array($request->per_page, [10, 20, 50, 100]) ? $request->per_page : 20;
        
        // Calculate date range based on period
        if ($reportPeriod === 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($reportPeriod === 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek()->endOfDay();
        } elseif ($reportPeriod === 'monthly') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        } else {
            // Custom range
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->subMonths(3);
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Get customers with their orders in the date range
        $customersQuery = Customer::withCount([
            'orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])->with(['orders' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate])
                  ->orderBy('created_at', 'desc');
        }]);
        
        // Get all customers and calculate their stats
        $allCustomers = $customersQuery->get();
        
        // Add calculated fields to each customer
        $customersWithStats = $allCustomers->map(function($customer) {
            $ordersInPeriod = $customer->orders;
            $totalSpent = (float) $ordersInPeriod->sum('total_amount');
            $lastOrder = $ordersInPeriod->first() ? $ordersInPeriod->first()->created_at : null;
            
            $customer->total_spent = $totalSpent;
            $customer->last_order = $lastOrder;
            
            return $customer;
        });
        
        // Sort by total spent descending
        $customersWithStats = $customersWithStats->sortByDesc('total_spent')->values();
        
        // Create paginator manually
        $currentPage = $request->get('page', 1);
        $items = $customersWithStats->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $customers = new LengthAwarePaginator(
            $items,
            $customersWithStats->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // Calculate overall statistics
        $totalCustomers = Customer::count();
        $regularCustomers = Customer::where('is_regular', true)->count();
        
        $allOrdersInPeriod = Order::whereBetween('created_at', [$startDate, $endDate])->get();
        $totalOrders = $allOrdersInPeriod->count();
        $totalSales = (float) $allOrdersInPeriod->sum('total_amount');
        $avgOrderValue = $totalOrders > 0 ? (float) ($totalSales / $totalOrders) : 0;
        
        // Repeat customers: customers with more than 1 order in the period
        $repeatCustomers = $allCustomers->filter(function($customer) {
            return $customer->orders_count > 1;
        })->count();
        
        // Generate chart data (top customers by revenue)
        $chartData = $this->generateCustomerChartData($allCustomers, $startDate, $endDate);
        
        return view('reports.customer', compact(
            'customers',
            'totalCustomers',
            'regularCustomers',
            'totalOrders',
            'totalSales',
            'avgOrderValue',
            'repeatCustomers',
            'chartData',
            'startDate',
            'endDate',
            'reportPeriod',
            'perPage'
        ));
    }
    
    /**
     * Generate chart data for customer report.
     *
     * @param  \Illuminate\Support\Collection  $customers
     * @param  Carbon  $startDate
     * @param  Carbon  $endDate
     * @return array
     */
    private function generateCustomerChartData($customers, $startDate, $endDate)
    {
        // Get top 10 customers by revenue (using total_spent which is already calculated)
        $topCustomers = $customers->sortByDesc('total_spent')->take(10);
        
        $names = [];
        $revenues = [];
        $orders = [];
        
        foreach ($topCustomers as $customer) {
            if ($customer->total_spent > 0) { // Only include customers with orders
                $names[] = $customer->name;
                $revenues[] = (float) $customer->total_spent;
                $orders[] = $customer->orders_count;
            }
        }
        
        return [
            'names' => $names,
            'revenues' => $revenues,
            'orders' => $orders,
        ];
    }

    /**
     * Display the inventory report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function inventoryReport(Request $request)
    {
        $reportPeriod = $request->period ?? 'custom';
        $perPage = in_array($request->per_page, [10, 20, 50, 100]) ? $request->per_page : 20;
        
        // Calculate date range based on period
        if ($reportPeriod === 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($reportPeriod === 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek()->endOfDay();
        } elseif ($reportPeriod === 'monthly') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        } else {
            // Custom range
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->subMonth();
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Get current inventory items grouped by type
        // Get unique types and their current quantities
        $inventoryItems = InventoryItem::all();
        $currentInventory = $inventoryItems->groupBy('type')->map(function ($items, $type) {
            $firstItem = $items->first();
            $maxUpdated = $items->max('updated_at');
            return (object)[
                'id' => $firstItem ? $firstItem->id : null,
                'type' => $type,
                'quantity' => $items->sum('quantity'),
                'updated_at' => $maxUpdated ? Carbon::parse($maxUpdated) : Carbon::now(),
            ];
        })->values();
        
        // Get inventory transactions within date range
        $baseQuery = InventoryTransaction::whereBetween('created_at', [$startDate, $endDate])
            ->with(['inventoryItem', 'user', 'order']);
        
        // Apply item type filter if provided
        if ($request->filled('item_type') && $request->item_type !== 'all') {
            $baseQuery->whereHas('inventoryItem', function($q) use ($request) {
                $q->where('type', $request->item_type);
            });
        }
        
        // Get paginated inventory logs
        $inventoryLogs = $baseQuery->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        
        // Calculate statistics for all transactions in date range (without filters)
        $allTransactions = InventoryTransaction::whereBetween('created_at', [$startDate, $endDate])
            ->with('inventoryItem')
            ->get();
        
        $totalTransactions = $allTransactions->count();
        $totalIncoming = $allTransactions->where('quantity_change', '>', 0)->sum('quantity_change');
        $totalOutgoing = abs($allTransactions->where('quantity_change', '<', 0)->sum('quantity_change'));
        
        // Calculate item stats by type
        $itemStats = [];
        foreach ($currentInventory as $item) {
            $typeTransactions = $allTransactions->filter(function($transaction) use ($item) {
                return $transaction->inventoryItem && $transaction->inventoryItem->type === $item->type;
            });
            
            $incoming = $typeTransactions->where('quantity_change', '>', 0)->sum('quantity_change');
            $outgoing = abs($typeTransactions->where('quantity_change', '<', 0)->sum('quantity_change'));
            
            $itemStats[$item->type] = [
                'current' => $item->quantity,
                'incoming' => $incoming ?: 0,
                'outgoing' => $outgoing ?: 0,
                'last_updated' => $item->updated_at,
            ];
        }
        
        return view('reports.inventory', compact(
            'currentInventory',
            'inventoryLogs',
            'totalTransactions',
            'totalIncoming',
            'totalOutgoing',
            'itemStats',
            'startDate',
            'endDate',
            'reportPeriod',
            'perPage'
        ));
    }

    /**
     * Export sales report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportSalesReport(Request $request)
    {
        return redirect()->back()
            ->with('info', 'Functionality disabled. This is a UI-only demo.');
    }

    /**
     * Export delivery report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportDeliveryReport(Request $request)
    {
        return redirect()->back()
            ->with('info', 'Functionality disabled. This is a UI-only demo.');
    }

    /**
     * Export customer report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportCustomerReport(Request $request)
    {
        return redirect()->back()
            ->with('info', 'Functionality disabled. This is a UI-only demo.');
    }

    /**
     * Export inventory report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportInventoryReport(Request $request)
    {
        return redirect()->back()
            ->with('info', 'Functionality disabled. This is a UI-only demo.');
    }
}
