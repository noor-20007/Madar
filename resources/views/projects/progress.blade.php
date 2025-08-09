@extends('layouts.app')

@section('title', __('general.progress_report') . ' - ' . $project->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">{{ __('general.progress_report') }}</h2>
            <h5 class="text-muted">{{ $project->name }} - {{ \Carbon\Carbon::now()->format('d-M-Y') }}</h5>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="fas fa-print me-2"></i>{{ __('general.print_report') }}
            </button>
            <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>{{ __('general.back') }}
            </a>
        </div>
    </div>

    <!-- Progress Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 progress-table">
                    <thead>
                        <tr class="table-header">
                            <th style="width: 5%; text-align: center;">SL</th>
                            <th style="width: 10%; text-align: center;">Working Zone/Facility</th>
                            <th style="width: 20%; text-align: center;">Activity Description</th>
                            <th style="width: 8%; text-align: center;">TOTAL QUANTITY</th>
                            <th style="width: 6%; text-align: center;">UNIT</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="previous-header">Previous</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="current-header">Current</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="completed-header">Completed</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="remaining-header">Remaining</th>
                            <th style="width: 10%; text-align: center;">Target Completion Date</th>
                        </tr>
                        <tr class="table-header">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="previous-subheader">Qty Completed Previous</th>
                            <th class="previous-subheader">Completed Previous %</th>
                            <th class="current-subheader">Qty Completed Today</th>
                            <th class="current-subheader">Completed Today %</th>
                            <th class="completed-subheader">Total Qty Completed</th>
                            <th class="completed-subheader">Total Completed %</th>
                            <th class="remaining-subheader">Total Quantity Remaining</th>
                            <th class="remaining-subheader">Total Remaining %</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->items as $index => $item)
                            @php
                                $previousQuantity = $item->dailyProgress->where('progress_date', '<', \Carbon\Carbon::today())->sum('quantity');
                                $todayQuantity = $item->dailyProgress->where('progress_date', \Carbon\Carbon::today())->sum('quantity');
                                $totalCompleted = $previousQuantity + $todayQuantity;
                                $remaining = $item->total_quantity - $totalCompleted;
                                
                                $previousPercentage = $item->total_quantity > 0 ? round(($previousQuantity / $item->total_quantity) * 100, 2) : 0;
                                $todayPercentage = $item->total_quantity > 0 ? round(($todayQuantity / $item->total_quantity) * 100, 2) : 0;
                                $totalCompletedPercentage = $item->total_quantity > 0 ? round(($totalCompleted / $item->total_quantity) * 100, 2) : 0;
                                $remainingPercentage = $item->total_quantity > 0 ? round(($remaining / $item->total_quantity) * 100, 2) : 0;
                            @endphp
                            <tr>
                                <td class="sl-cell">{{ $index + 1 }}</td>
                                <td class="zone-cell">ALL</td>
                                <td class="activity-cell">{{ $item->workItem->name }}</td>
                                <td class="quantity-cell">{{ number_format($item->total_quantity, 2) }}</td>
                                <td class="unit-cell">{{ strtoupper($item->workItem->unit) }}</td>
                                <td class="previous-cell">{{ number_format($previousQuantity, 2) }}</td>
                                <td class="previous-cell">{{ $previousPercentage }}%</td>
                                <td class="current-cell">{{ number_format($todayQuantity, 2) }}</td>
                                <td class="current-cell">{{ $todayPercentage }}%</td>
                                <td class="completed-cell">{{ number_format($totalCompleted, 2) }}</td>
                                <td class="completed-cell">{{ $totalCompletedPercentage }}%</td>
                                <td class="remaining-cell">{{ number_format($remaining, 2) }}</td>
                                <td class="remaining-cell">{{ $remainingPercentage }}%</td>
                                <td class="date-cell">{{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d-M-y') : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="footer-row">
                            <td colspan="12" class="footer-total">Total</td>
                            <td colspan="2" class="footer-executed">Total Executed = {{ number_format($project->items->sum(function($item) { return $item->dailyProgress->sum('quantity'); }), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Table Styles */
    .progress-table {
        font-size: 14px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .progress-table th, .progress-table td {
        padding: 12px 8px;
        vertical-align: middle;
        border: 2px solid #1e3a8a;
        text-align: center;
        font-weight: 500;
    }
    
    /* Header Styles */
    .table-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        font-weight: bold;
        font-size: 15px;
    }
    
    .table-header th {
        border: 2px solid #1e3a8a;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    
    /* Subheader Styles */
    .previous-header {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: white;
        font-weight: bold;
    }
    
    .current-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        font-weight: bold;
    }
    
    .completed-header {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
        font-weight: bold;
    }
    
    .remaining-header {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        font-weight: bold;
    }
    
    .previous-subheader {
        background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
        color: #166534;
        font-weight: bold;
        border: 2px solid #22c55e;
    }
    
    .current-subheader {
        background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
        color: #1e40af;
        font-weight: bold;
        border: 2px solid #3b82f6;
    }
    
    .completed-subheader {
        background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
        color: #9a3412;
        font-weight: bold;
        border: 2px solid #f97316;
    }
    
    .remaining-subheader {
        background: linear-gradient(135deg, #d1d5db 0%, #9ca3af 100%);
        color: #374151;
        font-weight: bold;
        border: 2px solid #6b7280;
    }
    
    /* Body Cell Styles */
    .sl-cell, .zone-cell {
        background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
        font-weight: bold;
        color: #374151;
    }
    
    .activity-cell {
        background: white;
        text-align: left;
        font-weight: 500;
        color: #1f2937;
    }
    
    .quantity-cell, .unit-cell, .date-cell {
        background: white;
        font-weight: 500;
        color: #1f2937;
    }
    
    .previous-cell {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        font-weight: 500;
    }
    
    .current-cell {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        font-weight: 500;
    }
    
    .completed-cell {
        background: linear-gradient(135deg, #ffedd5 0%, #fed7aa 100%);
        color: #9a3412;
        font-weight: 500;
    }
    
    .remaining-cell {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        color: #374151;
        font-weight: 500;
    }
    
    /* Footer Styles */
    .footer-row {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        font-weight: bold;
    }
    
    .footer-total {
        text-align: left;
        color: #1f2937;
        font-size: 16px;
    }
    
    .footer-executed {
        text-align: center;
        color: #1f2937;
        font-size: 16px;
    }
    
    /* Hover Effects */
    .progress-table tbody tr:hover {
        transform: scale(1.01);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    /* Print Styles */
    @media print {
        .btn {
            display: none !important;
        }
        
        .progress-table {
            font-size: 12px;
        }
        
        .progress-table th, .progress-table td {
            padding: 8px 4px;
        }
        
        .table-header {
            background: #1e3a8a !important;
            color: white !important;
        }
        
        .previous-header, .current-header, .completed-header, .remaining-header {
            background: #1e3a8a !important;
            color: white !important;
        }
        
        .previous-subheader {
            background: #22c55e !important;
            color: white !important;
        }
        
        .current-subheader {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        .completed-subheader {
            background: #f97316 !important;
            color: white !important;
        }
        
        .remaining-subheader {
            background: #6b7280 !important;
            color: white !important;
        }
        
        .sl-cell, .zone-cell {
            background: #d1d5db !important;
            color: #374151 !important;
        }
        
        .previous-cell {
            background: #22c55e !important;
            color: white !important;
        }
        
        .current-cell {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        .completed-cell {
            background: #f97316 !important;
            color: white !important;
        }
        
        .remaining-cell {
            background: #6b7280 !important;
            color: white !important;
        }
    }
</style>
@endsection
