<!-- resources/views/reports/exports/inventory_pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h1, h2, h3 {
            margin-top: 0;
            color: #00B8D4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .header h1 {
            margin-bottom: 5px;
        }
        .summary {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 5px;
        }
        .summary-item {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #777;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><span style="color: #01579B;">CLEAR</span><span style="color: #00B8D4;">pro</span> Water Refilling Station</h1>
        <h2>Inventory Report</h2>
        <p>Period: {{ $startDate->format('F d, Y') }} to {{ $endDate->format('F d, Y') }}</p>
        <p>Generated: {{ now()->format('F d, Y h:i A') }}</p>
    </div>
    
    <div class="summary">
        <h3>Summary</h3>
        <div class="summary-item">
            <strong>Total Transactions:</strong> {{ $totalTransactions }}
        </div>
        <div class="summary-item">
            <strong>Total Incoming:</strong> +{{ $totalIncoming }}
        </div>
        <div class="summary-item">
            <strong>Total Outgoing:</strong> -{{ $totalOutgoing }}
        </div>
        <div class="summary-item">
            <strong>Net Change:</strong> {{ $totalIncoming - $totalOutgoing }}
        </div>
    </div>
    
    <h3>Current Inventory Levels</h3>
    <table>
        <thead>
            <tr>
                <th>Item Type</th>
                <th>Current Quantity</th>
                <th>Incoming (Period)</th>
                <th>Outgoing (Period)</th>
                <th>Last Updated</th>
            </tr>
        </thead>
        <tbody>
            @foreach($currentInventory as $item)
            <tr>
                <td>{{ ucfirst($item->type) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>+{{ $itemStats[$item->type]['incoming'] }}</td>
                <td>-{{ $itemStats[$item->type]['outgoing'] }}</td>
                <td>{{ $item->updated_at->format('M d, Y h:i A') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <h3>Inventory Transaction History</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date & Time</th>
                <th>Item</th>
                <th>Change</th>
                <th>User</th>
                <th>Order #</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventoryLogs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                <td>{{ ucfirst($log->inventoryItem->type) }}</td>
                <td>{{ $log->quantity_change > 0 ? '+' : '' }}{{ $log->quantity_change }}</td>
                <td>{{ $log->user->name ?? 'System' }}</td>
                <td>{{ $log->order_id ? "#{$log->order_id}" : '-' }}</td>
                <td>{{ $log->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Prepared by: {{ Auth::user()->name }}</p>
        <p>© {{ date('Y') }} <span style="color: #01579B;">CLEAR</span><span style="color: #00B8D4;">pro</span> Water Refilling Station. All rights reserved.</p>
    </div>
</body>
</html>
