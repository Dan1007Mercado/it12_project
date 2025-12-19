@extends('layouts.app')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #00B8D4, #01579B);
        border-radius: 1rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 184, 212, 0.2);
    }
    
    .page-header h1 {
        color: white;
        margin: 0;
        font-size: 2.5rem;
        font-weight: 800;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.75rem;
        }
        
        .page-header .btn {
            margin-top: 1rem;
            width: 100%;
        }
    }
    
    @media (max-width: 576px) {
        .page-header {
            padding: 1rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
    }
    
    .page-header .btn {
        background: white;
        color: #00B8D4;
        border: none;
        border-radius: 0.75rem;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .page-header .btn-success {
        background: #16a34a;
        color: white;
        border: none;
    }
    
    .page-header .btn-success:hover {
        background: #15803d;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(22, 163, 74, 0.3);
    }
    
    .page-header .btn:hover {
        background: #F5F5F5;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
    }
    
    .filter-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        padding: 1.5rem;
        margin-bottom: 2rem;
        border-left: 4px solid #00B8D4;
    }
    
    .filter-card .form-control,
    .filter-card .form-select {
        border: 2px solid #CFD8DC;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
    }
    
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #00B8D4;
        box-shadow: 0 0 0 0.2rem rgba(0, 184, 212, 0.15);
    }
    
    .filter-card .btn-primary {
        background: #00B8D4;
        color: white;
        border: none;
        border-radius: 0.5rem;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
    }
    
    .filter-card .btn-primary:hover {
        background: #01579B;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 184, 212, 0.3);
    }
    
    .filter-card .btn-outline-secondary {
        border: 2px solid #CFD8DC;
        color: #606f7b;
        border-radius: 0.5rem;
    }
    
    .filter-card .btn-outline-secondary:hover {
        background: #CFD8DC;
        border-color: #CFD8DC;
    }
    
    .table-modern {
        margin: 0;
    }
    
    .table-modern thead {
        background: #CFD8DC;
    }
    
    .table-modern thead th {
        color: #01579B;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }
    
    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px solid #F5F5F5;
        vertical-align: middle;
    }
    
    .table-modern tbody tr:hover {
        background: #F5F5F5;
    }
    
    .badge-modern {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .badge-primary-modern {
        background: #00B8D4;
        color: white;
    }
    
    .badge-info-modern {
        background: #0dcaf0;
        color: #000;
    }
    
    .badge-secondary-modern {
        background: #6c757d;
        color: white;
    }
    
    .badge-dark-modern {
        background: #212529;
        color: white;
    }
    
    .badge-success-modern {
        background: #16a34a;
        color: white;
    }
    
    .badge-warning-modern {
        background: #d97706;
        color: white;
    }
    
    .badge-danger-modern {
        background: #e3342f;
        color: white;
    }
    
    .content-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .btn-outline-secondary {
        border: 2px solid #CFD8DC;
        color: #606f7b;
    }
    
    .btn-outline-secondary:hover {
        background: #CFD8DC;
        border-color: #CFD8DC;
        color: #01579B;
    }
</style>
<div class="container py-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="bi bi-archive me-2"></i>Inventory
                </h1>
                <p class="mb-0 mt-2" style="opacity: 0.9;">Manage your inventory items and stock levels</p>
            </div>
            <a href="{{ route('inventory.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i> Add New Item
            </a>
        </div>
    </div>
    
    <!-- Inventory Filters -->
    <div class="filter-card">
        <form action="{{ route('inventory.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="filter_type" class="form-label" style="color: #01579B; font-weight: 600;">Filter by Type</label>
                <select name="filter_type" id="filter_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="water" {{ request('filter_type') == 'water' ? 'selected' : '' }}>Water</option>
                    <option value="container" {{ request('filter_type') == 'container' ? 'selected' : '' }}>Containers</option>
                    <option value="cap" {{ request('filter_type') == 'cap' ? 'selected' : '' }}>Caps</option>
                    <option value="seal" {{ request('filter_type') == 'seal' ? 'selected' : '' }}>Seals</option>
                    <option value="other" {{ request('filter_type') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="show_low_stock" class="form-label" style="color: #01579B; font-weight: 600;">Stock Level</label>
                <select name="show_low_stock" id="show_low_stock" class="form-select">
                    <option value="">All Items</option>
                    <option value="1" {{ request('show_low_stock') == '1' ? 'selected' : '' }}>Low Stock Items</option>
                    <option value="2" {{ request('show_low_stock') == '2' ? 'selected' : '' }}>Critical Stock Items</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-filter me-1"></i> Apply Filters
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Low Stock Alert -->
    @if($lowStockCount > 0)
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert" style="background: #fff3cd; border-left: 4px solid #d97706; border-radius: 0.5rem;">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3" style="color: #d97706;"></i>
            <div>
                <h5 class="mb-1" style="color: #01579B; font-weight: 700;">Low Stock Alert</h5>
                <p class="mb-0" style="color: #606f7b;">{{ $lowStockCount }} {{ $lowStockCount == 1 ? 'item is' : 'items are' }} below the recommended threshold.</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    <!-- Main Inventory Table -->
    <div class="content-card">
        <div class="p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th class="text-center">Current Qty</th>
                            <th class="text-center">Threshold</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="color: #01579B;">{{ $item->name }}</div>
                                <small style="color: #606f7b;">{{ $item->description }}</small>
                            </td>
                            <td>
                                <span class="badge-modern {{ 
                                    $item->type == 'water' ? 'badge-primary-modern' :
                                    ($item->type == 'container' ? 'badge-info-modern' : 
                                    ($item->type == 'cap' ? 'badge-secondary-modern' : 
                                    ($item->type == 'seal' ? 'badge-dark-modern' : 'badge-secondary-modern')))
                                }}">
                                    {{ ucfirst($item->type) }}
                                </span>
                            </td>
                            <td class="text-center fw-bold" style="color: #01579B; font-size: 1.1rem;">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-center" style="color: #606f7b;">{{ $item->threshold }}</td>
                            <td>
                                @if($item->quantity <= $item->threshold/2)
                                    <span class="badge-modern badge-danger-modern">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Critical
                                    </span>
                                @elseif($item->quantity <= $item->threshold)
                                    <span class="badge-modern badge-warning-modern">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>Low Stock
                                    </span>
                                @else
                                    <span class="badge-modern badge-success-modern">
                                        <i class="bi bi-check-circle-fill me-1"></i>In Stock
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown text-end">
                                    <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" style="background: #00B8D4; color: white; border: none; border-radius: 0.5rem;">
                                        Actions <i class="bi bi-chevron-down ms-1"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('inventory.show', $item->id) }}">
                                                <i class="bi bi-clock-history me-2"></i> View History
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('inventory.adjust', $item->id) }}">
                                                <i class="bi bi-sliders me-2"></i> Add Stock
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('inventory.edit', $item->id) }}">
                                                <i class="bi bi-pencil me-2"></i> Edit Item
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="dropdown-item text-danger delete-btn">
                                                    <i class="bi bi-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="bi bi-inbox mb-2" style="font-size: 3rem; color: #CFD8DC;"></i>
                                    <p class="mb-2" style="color: #606f7b;">No inventory items found</p>
                                    <a href="{{ route('inventory.create') }}" class="btn btn-sm" style="background: #00B8D4; color: white; border: none; border-radius: 0.5rem;">Add First Item</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($items->hasPages())
            <div class="px-4 py-3 border-top d-flex justify-content-center" style="background: #F5F5F5;">
                {{ $items->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
    
</div>

<!-- Export Inventory Modal -->
<div class="modal fade" id="exportInventoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Inventory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Select the format you want to export the inventory data in:</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('inventory.export', ['format' => 'csv']) }}" class="btn btn-outline-primary">
                        <i class="bi bi-filetype-csv me-2"></i> Export as CSV
                    </a>
                    <a href="{{ route('inventory.export', ['format' => 'pdf']) }}" class="btn btn-outline-danger">
                        <i class="bi bi-filetype-pdf me-2"></i> Export as PDF
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delete confirmation
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        const deleteBtn = form.querySelector('.delete-btn');
        deleteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this inventory item? This action cannot be undone.')) {
                form.submit();
            }
        });
    });
});
</script>
@endsection