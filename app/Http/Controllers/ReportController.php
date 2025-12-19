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
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Response;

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
        $reportPeriod = $request->period ?? 'monthly';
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
        $reportPeriod = $request->period ?? 'monthly';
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
        $reportPeriod = $request->period ?? 'monthly';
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
        $reportPeriod = $request->period ?? 'monthly';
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
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function exportSalesReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $reportPeriod = $request->period ?? 'monthly';
        $granularity = $request->granularity ?? 'daily';
        
        // Calculate date range based on period (same logic as salesReport)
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
        
        // Get all orders (no pagination for export)
        $orders = $baseQuery->orderBy('created_at', 'desc')->get();
        
        // Calculate statistics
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
        
        // Generate export based on format
        if ($format === 'pdf') {
            return $this->exportSalesPdf($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales);
        } elseif ($format === 'excel') {
            return $this->exportSalesExcel($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales);
        } elseif ($format === 'csv') {
            return $this->exportSalesCsv($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales);
        }
        
        return redirect()->back()->with('error', 'Invalid export format.');
    }
    
    /**
     * Export sales report as PDF.
     */
    private function exportSalesPdf($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales)
    {
        $html = view('reports.exports.sales_pdf', compact(
            'orders',
            'startDate',
            'endDate',
            'totalSales',
            'totalQuantity',
            'totalOrders',
            'paidOrders',
            'paidSales',
            'unpaidOrders',
            'unpaidSales'
        ))->render();
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'sales_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf';
        
        return Response::make($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    /**
     * Export sales report as Excel.
     */
    private function exportSalesExcel($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales)
    {
        $filename = 'sales_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';
        
        // Check if maatwebsite/excel is available
        try {
            if (class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
                $export = new class($orders) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithMapping {
                    private $orders;
                    
                    public function __construct($orders) {
                        $this->orders = $orders;
                    }
                    
                    public function collection() {
                        return $this->orders;
                    }
                    
                    public function map($order): array {
                        return [
                            $order->id,
                            $order->created_at->format('Y-m-d'),
                            $order->customer->name,
                            $order->quantity,
                            $order->is_delivery ? 'Delivery' : 'Pick-up',
                            ucfirst($order->payment_status),
                            $order->total_amount,
                        ];
                    }
                    
                    public function headings(): array {
                        return ['Order ID', 'Date', 'Customer', 'Quantity', 'Type', 'Payment Status', 'Amount'];
                    }
                    
                    public function title(): string {
                        return 'Sales Report';
                    }
                };
                
                return \Maatwebsite\Excel\Facades\Excel::download($export, $filename);
            }
        } catch (\Exception $e) {
            // Fallback to CSV if Excel package is not available or fails
        }
        
        // Fallback: Generate CSV if Excel package is not available
        return $this->exportSalesCsv($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales);
    }
    
    /**
     * Export sales report as CSV.
     */
    private function exportSalesCsv($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales)
    {
        $filename = 'sales_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];
        
        $callback = function() use ($orders, $startDate, $endDate, $totalSales, $totalQuantity, $totalOrders, $paidOrders, $paidSales, $unpaidOrders, $unpaidSales) {
            $file = fopen('php://output', 'w');
            
            // Add summary rows
            fputcsv($file, ['Sales Report Summary']);
            fputcsv($file, ['Period', $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d')]);
            fputcsv($file, ['Total Sales', '₱' . number_format($totalSales, 2)]);
            fputcsv($file, ['Total Orders', $totalOrders]);
            fputcsv($file, ['Paid Orders', $paidOrders . ' (₱' . number_format($paidSales, 2) . ')']);
            fputcsv($file, ['Unpaid Orders', $unpaidOrders . ' (₱' . number_format($unpaidSales, 2) . ')']);
            fputcsv($file, ['Water Sold', $totalQuantity . ' containers']);
            fputcsv($file, []); // Empty row
            
            // Add headers
            fputcsv($file, ['Order ID', 'Date', 'Customer', 'Quantity', 'Type', 'Payment Status', 'Amount']);
            
            // Add data rows
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->created_at->format('Y-m-d'),
                    $order->customer->name,
                    $order->quantity,
                    $order->is_delivery ? 'Delivery' : 'Pick-up',
                    ucfirst($order->payment_status),
                    '₱' . number_format($order->total_amount, 2),
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export delivery report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function exportDeliveryReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $reportPeriod = $request->period ?? 'monthly';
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
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->startOfMonth();
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Base query for delivery orders
        $baseQuery = Order::where('is_delivery', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['customer', 'deliveryPerson', 'user']);
        
        // Apply filters
        if ($filterStatus !== 'all') {
            $baseQuery->where('order_status', $filterStatus);
        }
        if ($filterDriver !== 'all') {
            $baseQuery->where('delivery_user_id', $filterDriver);
        }
        
        // Get all deliveries (no pagination for export)
        $deliveries = $baseQuery->orderBy('created_at', 'desc')->get();
        
        // Calculate statistics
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
        
        // Generate export based on format
        if ($format === 'pdf') {
            return $this->exportDeliveryPdf($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries);
        } elseif ($format === 'excel') {
            return $this->exportDeliveryExcel($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries);
        } elseif ($format === 'csv') {
            return $this->exportDeliveryCsv($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries);
        }
        
        return redirect()->back()->with('error', 'Invalid export format.');
    }
    
    /**
     * Export delivery report as PDF.
     */
    private function exportDeliveryPdf($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries)
    {
        $html = view('reports.exports.delivery_pdf', compact(
            'deliveries',
            'startDate',
            'endDate',
            'totalDeliveries',
            'totalDeliveryAmount',
            'totalQuantity',
            'completedDeliveries',
            'pendingDeliveries'
        ))->render();
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'delivery_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf';
        
        return Response::make($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    /**
     * Export delivery report as Excel.
     */
    private function exportDeliveryExcel($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries)
    {
        $filename = 'delivery_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';
        
        try {
            if (class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
                $export = new class($deliveries) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithMapping {
                    private $deliveries;
                    
                    public function __construct($deliveries) {
                        $this->deliveries = $deliveries;
                    }
                    
                    public function collection() {
                        return $this->deliveries;
                    }
                    
                    public function map($delivery): array {
                        return [
                            $delivery->id,
                            $delivery->created_at->format('Y-m-d'),
                            $delivery->customer->name,
                            $delivery->quantity,
                            $delivery->deliveryPerson->name ?? 'Unassigned',
                            ucfirst($delivery->order_status),
                            $delivery->total_amount,
                        ];
                    }
                    
                    public function headings(): array {
                        return ['Order ID', 'Date', 'Customer', 'Quantity', 'Delivery Person', 'Status', 'Amount'];
                    }
                    
                    public function title(): string {
                        return 'Delivery Report';
                    }
                };
                
                return \Maatwebsite\Excel\Facades\Excel::download($export, $filename);
            }
        } catch (\Exception $e) {
            // Fallback to CSV
        }
        
        return $this->exportDeliveryCsv($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries);
    }
    
    /**
     * Export delivery report as CSV.
     */
    private function exportDeliveryCsv($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries)
    {
        $filename = 'delivery_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];
        
        $callback = function() use ($deliveries, $startDate, $endDate, $totalDeliveries, $totalDeliveryAmount, $totalQuantity, $completedDeliveries, $pendingDeliveries) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Delivery Report Summary']);
            fputcsv($file, ['Period', $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d')]);
            fputcsv($file, ['Total Deliveries', $totalDeliveries]);
            fputcsv($file, ['Total Amount', '₱' . number_format($totalDeliveryAmount, 2)]);
            fputcsv($file, ['Completed Deliveries', $completedDeliveries]);
            fputcsv($file, ['Pending Deliveries', $pendingDeliveries]);
            fputcsv($file, ['Water Delivered', $totalQuantity . ' containers']);
            fputcsv($file, []);
            
            fputcsv($file, ['Order ID', 'Date', 'Customer', 'Quantity', 'Delivery Person', 'Status', 'Amount']);
            
            foreach ($deliveries as $delivery) {
                fputcsv($file, [
                    $delivery->id,
                    $delivery->created_at->format('Y-m-d'),
                    $delivery->customer->name,
                    $delivery->quantity,
                    $delivery->deliveryPerson->name ?? 'Unassigned',
                    ucfirst($delivery->order_status),
                    '₱' . number_format($delivery->total_amount, 2),
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export customer report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function exportCustomerReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $reportPeriod = $request->period ?? 'monthly';
        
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
            
            $customer->total_spent = $totalSpent;
            
            return $customer;
        });
        
        // Sort by total spent descending
        $customers = $customersWithStats->sortByDesc('total_spent')->values();
        
        // Generate export based on format
        if ($format === 'pdf') {
            return $this->exportCustomerPdf($customers, $startDate, $endDate);
        } elseif ($format === 'excel') {
            return $this->exportCustomerExcel($customers, $startDate, $endDate);
        } elseif ($format === 'csv') {
            return $this->exportCustomerCsv($customers, $startDate, $endDate);
        }
        
        return redirect()->back()->with('error', 'Invalid export format.');
    }
    
    /**
     * Export customer report as PDF.
     */
    private function exportCustomerPdf($customers, $startDate, $endDate)
    {
        $html = view('reports.exports.customers_pdf', compact(
            'customers',
            'startDate',
            'endDate'
        ))->render();
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'customer_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf';
        
        return Response::make($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    /**
     * Export customer report as Excel.
     */
    private function exportCustomerExcel($customers, $startDate, $endDate)
    {
        $filename = 'customer_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';
        
        try {
            if (class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
                $export = new class($customers) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithMapping {
                    private $customers;
                    
                    public function __construct($customers) {
                        $this->customers = $customers;
                    }
                    
                    public function collection() {
                        return $this->customers;
                    }
                    
                    public function map($customer): array {
                        return [
                            $customer->id,
                            $customer->name,
                            $customer->phone,
                            $customer->is_regular ? 'Regular' : 'Non-Regular',
                            $customer->orders_count,
                            $customer->total_spent,
                            $customer->orders_count > 0 ? $customer->total_spent / $customer->orders_count : 0,
                        ];
                    }
                    
                    public function headings(): array {
                        return ['ID', 'Name', 'Phone', 'Type', 'Orders', 'Total Spent', 'Avg. Order'];
                    }
                    
                    public function title(): string {
                        return 'Customer Report';
                    }
                };
                
                return \Maatwebsite\Excel\Facades\Excel::download($export, $filename);
            }
        } catch (\Exception $e) {
            // Fallback to CSV
        }
        
        return $this->exportCustomerCsv($customers, $startDate, $endDate);
    }
    
    /**
     * Export customer report as CSV.
     */
    private function exportCustomerCsv($customers, $startDate, $endDate)
    {
        $filename = 'customer_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];
        
        $callback = function() use ($customers, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Customer Report Summary']);
            fputcsv($file, ['Period', $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d')]);
            fputcsv($file, ['Total Customers', $customers->count()]);
            fputcsv($file, ['Regular Customers', $customers->where('is_regular', true)->count()]);
            fputcsv($file, ['Non-Regular Customers', $customers->where('is_regular', false)->count()]);
            fputcsv($file, []);
            
            fputcsv($file, ['ID', 'Name', 'Phone', 'Type', 'Orders', 'Total Spent', 'Avg. Order']);
            
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->id,
                    $customer->name,
                    $customer->phone,
                    $customer->is_regular ? 'Regular' : 'Non-Regular',
                    $customer->orders_count,
                    '₱' . number_format($customer->total_spent, 2),
                    '₱' . number_format($customer->orders_count > 0 ? $customer->total_spent / $customer->orders_count : 0, 2),
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export inventory report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    public function exportInventoryReport(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $reportPeriod = $request->period ?? 'monthly';
        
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
            $startDate = $request->start_date 
                ? Carbon::parse($request->start_date)->startOfDay() 
                : Carbon::now()->subMonth();
            $endDate = $request->end_date 
                ? Carbon::parse($request->end_date)->endOfDay() 
                : Carbon::now()->endOfDay();
        }
        
        // Get current inventory items grouped by type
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
        
        // Get all inventory logs (no pagination for export)
        $inventoryLogs = $baseQuery->orderBy('created_at', 'desc')->get();
        
        // Calculate statistics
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
        
        // Generate export based on format
        if ($format === 'pdf') {
            return $this->exportInventoryPdf($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats);
        } elseif ($format === 'excel') {
            return $this->exportInventoryExcel($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats);
        } elseif ($format === 'csv') {
            return $this->exportInventoryCsv($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats);
        }
        
        return redirect()->back()->with('error', 'Invalid export format.');
    }
    
    /**
     * Export inventory report as PDF.
     */
    private function exportInventoryPdf($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats)
    {
        $html = view('reports.exports.inventory_pdf', compact(
            'currentInventory',
            'inventoryLogs',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalIncoming',
            'totalOutgoing',
            'itemStats'
        ))->render();
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'inventory_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf';
        
        return Response::make($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
    
    /**
     * Export inventory report as Excel.
     */
    private function exportInventoryExcel($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats)
    {
        $filename = 'inventory_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';
        
        try {
            if (class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
                $export = new class($inventoryLogs) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithMapping {
                    private $inventoryLogs;
                    
                    public function __construct($inventoryLogs) {
                        $this->inventoryLogs = $inventoryLogs;
                    }
                    
                    public function collection() {
                        return $this->inventoryLogs;
                    }
                    
                    public function map($log): array {
                        return [
                            $log->id,
                            $log->created_at->format('Y-m-d H:i'),
                            ucfirst($log->inventoryItem->type),
                            $log->quantity_change > 0 ? '+' : '' . $log->quantity_change,
                            $log->user->name ?? 'System',
                            $log->order_id ? "#{$log->order_id}" : '-',
                            $log->notes ?? '-',
                        ];
                    }
                    
                    public function headings(): array {
                        return ['ID', 'Date & Time', 'Item', 'Change', 'User', 'Order #', 'Notes'];
                    }
                    
                    public function title(): string {
                        return 'Inventory Transactions';
                    }
                };
                
                return \Maatwebsite\Excel\Facades\Excel::download($export, $filename);
            }
        } catch (\Exception $e) {
            // Fallback to CSV
        }
        
        return $this->exportInventoryCsv($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats);
    }
    
    /**
     * Export inventory report as CSV.
     */
    private function exportInventoryCsv($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats)
    {
        $filename = 'inventory_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];
        
        $callback = function() use ($currentInventory, $inventoryLogs, $startDate, $endDate, $totalTransactions, $totalIncoming, $totalOutgoing, $itemStats) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Inventory Report Summary']);
            fputcsv($file, ['Period', $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d')]);
            fputcsv($file, ['Total Transactions', $totalTransactions]);
            fputcsv($file, ['Total Incoming', '+' . $totalIncoming]);
            fputcsv($file, ['Total Outgoing', '-' . $totalOutgoing]);
            fputcsv($file, ['Net Change', $totalIncoming - $totalOutgoing]);
            fputcsv($file, []);
            
            fputcsv($file, ['Current Inventory Levels']);
            fputcsv($file, ['Item Type', 'Current Quantity', 'Incoming', 'Outgoing']);
            foreach ($currentInventory as $item) {
                fputcsv($file, [
                    ucfirst($item->type),
                    $item->quantity,
                    '+' . $itemStats[$item->type]['incoming'],
                    '-' . $itemStats[$item->type]['outgoing'],
                ]);
            }
            fputcsv($file, []);
            
            fputcsv($file, ['Inventory Transaction History']);
            fputcsv($file, ['ID', 'Date & Time', 'Item', 'Change', 'User', 'Order #', 'Notes']);
            
            foreach ($inventoryLogs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i'),
                    ucfirst($log->inventoryItem->type),
                    ($log->quantity_change > 0 ? '+' : '') . $log->quantity_change,
                    $log->user->name ?? 'System',
                    $log->order_id ? "#{$log->order_id}" : '-',
                    $log->notes ?? '-',
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }
}
