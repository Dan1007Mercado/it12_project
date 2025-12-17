<!-- resources/views/reports/exports/delivery_pdf.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Report</title>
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
        <h2>Delivery Report</h2>
        <p>Period: {{ $startDate->format('F d, Y') }} to {{ $endDate->format('F d, Y') }}</p>
        <p>Generated: {{ now()->format('F d, Y h:i A') }}</p>
    </div>
    
    <div class="summary">
        <h3>Summary</h3>
        <div class="summary-item">
            <strong>Total Deliveries:</strong> {{ $totalDeliveries }}
        </div>
        <div class="summary-item">
            <strong>Total Amount:</strong> ₱{{ number_format($totalDeliveryAmount, 2) }}
        </div>
        <div class="summary-item">
            <strong>Completed Deliveries:</strong> {{ $completedDeliveries }}
        </div>
        <div class="summary-item">
            <strong>Pending Deliveries:</strong> {{ $pendingDeliveries }}
        </div>
        <div class="summary-item">
            <strong>Water Delivered:</strong> {{ $totalQuantity }} containers
        </div>
    </div>
    
    <h3>Delivery Details</h3>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Quantity</th>
                <th>Delivery Person</th>
                <th>Status</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveries as $delivery)
            <tr>
                <td>{{ $delivery->id }}</td>
                <td>{{ $delivery->created_at->format('M d, Y') }}</td>
                <td>{{ $delivery->customer->name }}</td>
                <td>{{ $delivery->quantity }}</td>
                <td>{{ $delivery->deliveryPerson->name ?? 'Unassigned' }}</td>
                <td>{{ ucfirst($delivery->order_status) }}</td>
                <td>₱{{ number_format($delivery->total_amount, 2) }}</td>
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
