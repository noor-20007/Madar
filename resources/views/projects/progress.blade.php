@extends('layouts.app')

@section('title', __('general.progress_report') . ' - ' . $project->name)

@section('content')
<div class="container-fluid">
    <!-- Header (Hidden when printing) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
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

    <!-- Print Header (Visible only when printing) -->
    <div class="print-header d-none">
        <div class="text-center mb-3">
            <h2 class="mb-1">{{ __('general.progress_report') }}</h2>
            <h3 class="mb-0">{{ $project->name }}</h3>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <div><strong>{{ __('general.date') }}:</strong> {{ \Carbon\Carbon::now()->format('d-M-Y') }}</div>
            <div><strong>{{ __('general.prepared_by') }}:</strong> {{ Auth::user()->name ?? __('general.system') }}</div>
        </div>
    </div>

    <!-- Progress Table -->
    <div class="card printable-area">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 progress-table">
                    <thead>
                        <tr class="table-header">
                            <th style="width: 5%; background: #374151; color: #fff; text-align: center;"></th>
                            <th style="width: 10%; background: #374151; color: #fff; text-align: center;"></th>
                            <th style="width: 20%; background:#374151; color: #fff; text-align: center;"></th>
                            <th style="width: 8%; background: #374151; color: #fff; text-align: center;"></th>
                            <th style="width: 6%; background:#374151; color: #fff; text-align: center;"></th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="previous-header">{{ __('general.previous') }}</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="current-header">{{ __('general.current') }}</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="completed-header">{{ __('general.completed') }}</th>
                            <th colspan="2" style="width: 12%; text-align: center;" class="remaining-header">{{ __('general.remaining') }}</th>
                            <th style="width: 10%; background:rgb(76, 142, 248); color: #fff; text-align: center;"></th>
                        </tr>
                        <tr class="table-header">
                            <th>SL</th>
                            <th>{{ __('general.working_zone') }}</th>
                            <th>{{ __('general.activity_description') }}</th>
                            <th>{{ __('general.total_quantity') }}</th>
                            <th>{{ __('general.unit') }}</th>
                            <th class="previous-subheader">{{ __('general.qty_completed_previous') }}</th>
                            <th class="previous-subheader">{{ __('general.completed_previous_percentage') }}</th>
                            <th class="current-subheader">{{ __('general.qty_completed_today') }}</th>
                            <th class="current-subheader">{{ __('general.completed_today_percentage') }}</th>
                            <th class="completed-subheader">{{ __('general.total_qty_completed') }}</th>
                            <th class="completed-subheader">{{ __('general.total_completed_percentage') }}</th>
                            <th class="remaining-subheader">{{ __('general.total_quantity_remaining') }}</th>
                            <th class="remaining-subheader">{{ __('general.total_remaining_percentage') }}</th>
                            <th>{{ __('general.target_completion_date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->items as $index => $item)
                            @php
                                $previousQuantity = $item->dailyProgress->where('progress_date', '<', \Carbon\Carbon::today())->sum('quantity');
                                $todayQuantity = $item->dailyProgress->where('progress_date', \Carbon\Carbon::today())->sum('quantity');
                                $totalCompleted = $previousQuantity + $todayQuantity;
                                $remaining = $item->total_quantity - $totalCompleted;
                                
                                $todayProgress = $item->dailyProgress
                                    ->where('progress_date', \Carbon\Carbon::today()->toDateString())
                                    ->sum('quantity');
                                
                                $todayPercentage = $item->total_quantity > 0 
                                    ? ($todayProgress / $item->total_quantity) * 100 
                                    : 0;
      
                                $previousPercentage = $item->total_quantity > 0 ? round(($previousQuantity / $item->total_quantity) * 100, 2) : 0;
                                // $todayPercentage = $item->total_quantity > 0 ? round(($todayQuantity / $item->total_quantity) * 100, 2) : 0;
                                $totalCompletedPercentage = $item->total_quantity > 0 ? round(($totalCompleted / $item->total_quantity) * 100, 2) : 0;
                                $remainingPercentage = $item->total_quantity > 0 ? round(($remaining / $item->total_quantity) * 100, 2) : 0;
                            @endphp
                            <tr>
                                <td class="sl-cell">{{ $index + 1 }}</td>
                                <td class="zone-cell">{{ $project->working_zone ?? __('general.all') }}</td>
                                <td class="activity-cell">{{ $item->workItem->name }}</td>
                                <td class="quantity-cell">{{ number_format($item->total_quantity, 2) }}</td>
                                <td class="unit-cell">{{ strtoupper($item->workItem->unit) }}</td>
                                <td class="previous-cell">{{ number_format($previousQuantity, 2) }}</td>
                                <td class="previous-cell">{{ $previousPercentage }}%</td>
                                <td>{{ number_format($todayProgress) }}</td>
                                <td>{{ number_format($todayPercentage, 2) }}%</td>
                                <td class="completed-cell">{{ number_format($totalCompleted, 2) }}</td>
                                <td class="completed-cell">{{ $totalCompletedPercentage }}%</td>
                                <td class="remaining-cell">{{ number_format($remaining, 2) }}</td>
                                <td class="remaining-cell">{{ $remainingPercentage }}%</td>
                                <td class="date-cell">{{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d-M-y') : __('general.na') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="footer-row">
                            <td colspan="12" class="footer-total">{{ __('general.total') }}</td>
                            <td colspan="2" class="footer-executed">{{ __('general.total_executed') }} = {{ number_format($project->items->sum(function($item) { return $item->dailyProgress->sum('quantity'); }), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Print-specific styles */
    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            background: white !important;
            color: black !important;
            font-size: 10pt;
            zoom: 90%;
        }

        .no-print {
            display: none !important;
        }

        .print-header {
            display: block !important;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }

        .printable-area {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        .progress-table {
            width: 100% !important;
            font-size: 9pt !important;
            border-collapse: collapse !important;
        }

        .progress-table th, 
        .progress-table td {
            padding: 4px 3px !important;
            border: 1px solid #ddd !important;
        }

        /* Simplify colors for printing */
        .table-header,
        .previous-header,
        .current-header,
        .completed-header,
        .remaining-header {
            background: #f0f0f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Subheaders */
        .previous-subheader { background: #e6f7ed !important; }
        .current-subheader { background: #e6f0ff !important; }
        .completed-subheader { background: #ffeedd !important; }
        .remaining-subheader { background: #f0f0f0 !important; }

        /* Body cells */
        .sl-cell, .zone-cell { background: #f8f9fa !important; }
        .previous-cell { background: #e6f7ed !important; }
        .current-cell { background: #e6f0ff !important; }
        .completed-cell { background: #ffeedd !important; }
        .remaining-cell { background: #f0f0f0 !important; }

        /* Footer */
        .footer-row { background: #f8f9fa !important; }
        .footer-total, .footer-executed { font-weight: bold; }

        /* Remove hover effects */
        .progress-table tbody tr:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        /* Prevent row breaks */
        tr { page-break-inside: avoid; }
    }

    /* Original screen styles */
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
    
    /* Subheader Styles */
    .previous-header {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: white;
    }
    
    .current-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }
    
    .completed-header {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
    }
    
    .remaining-header {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }
    
    .previous-subheader {
        background: linear-gradient(135deg, #bbf7d0 0%, #86efac 100%);
        color: #166534;
    }
    
    .current-subheader {
        background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
        color: #1e40af;
    }
    
    .completed-subheader {
        background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
        color: #9a3412;
    }
    
    .remaining-subheader {
        background: linear-gradient(135deg, #d1d5db 0%, #9ca3af 100%);
        color: #374151;
    }
    
    /* Body Cell Styles */
    .sl-cell, .zone-cell {
        background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
        font-weight: bold;
    }
    
    .activity-cell {
        background: white;
        text-align: left;
    }
    
    .previous-cell {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
    }
    
    .current-cell {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }
    
    .completed-cell {
        background: linear-gradient(135deg, #ffedd5 0%, #fed7aa 100%);
        color: #9a3412;
    }
    
    .remaining-cell {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        color: #374151;
    }
    
    /* Footer Styles */
    .footer-row {
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        font-weight: bold;
    }
    
    /* Hover Effects */
    .progress-table tbody tr:hover {
        transform: scale(1.01);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
</style>

<script>
    // Print optimization
    document.addEventListener('DOMContentLoaded', function() {
        // Set print header content
        const printHeader = document.querySelector('.print-header');
        printHeader.innerHTML = `
            <div class="text-center mb-3">
                <h2 class="mb-1">{{ __('general.progress_report') }}</h2>
                <h3 class="mb-0">{{ $project->name }}</h3>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <div><strong>Date:</strong> ${new Date().toLocaleDateString('en-US', {day: 'numeric', month: 'short', year: 'numeric'})}</div>
                <div><strong>Prepared By:</strong> {{ Auth::user()->name ?? 'System' }}</div>
            </div>
            <div class="d-flex justify-content-between">
                <div><strong>Project Start:</strong> {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d-M-Y') : 'N/A' }}</div>
                <div><strong>Project End:</strong> {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d-M-Y') : 'N/A' }}</div>
            </div>
        `;
    });

    // Print event handlers
    window.addEventListener('beforeprint', () => {
        document.querySelector('.print-header').classList.remove('d-none');
    });

    window.addEventListener('afterprint', () => {
        document.querySelector('.print-header').classList.add('d-none');
    });
</script>
@endsection