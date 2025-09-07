@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('projects.index') }}" class="text-muted text-decoration-none">
            {{ __('general.projects') }}
        </a>
    </li>
@endsection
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
                <button onclick="window.print()" class="btn btn-info me-2">
                    <i class="fas fa-print me-2"></i>{{ __('general.print') }}
                </button>
                <a href="{{ route('projects.progress.export', ['project' => $project->id, 'from_date' => $fromDate, 'to_date' => $toDate]) }}"
                    class="btn btn-success me-2">
                    <i class="fas fa-file-excel me-2"></i>{{ __('general.export_excel') }}
                </a>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('general.back') }}
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('projects.progress', $project->id) }}"
            class="row g-2 align-items-end mb-4 no-print">
            <div class="col-md-3">
                <label class="form-label fw-semibold">{{ __('general.from_date') }}</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date', $fromDate) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">{{ __('general.to_date') }}</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date', $toDate) }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i>{{ __('general.filter') }}
                </button>
                <a href="{{ route('projects.progress', $project->id) }}" class="btn btn-secondary">
                    <i class="fas fa-undo me-1"></i>{{ __('general.reset') }}
                </a>
            </div>
        </form>

        <!-- Working Zone -->
        <div class="working-zone-display no-print mb-4 p-3 border rounded">
            <i class="fas fa-map-marker-alt me-2"></i>
            <strong>{{ __('general.working_zone') }}:</strong> {{ $project->working_zone ?? __('general.all') }}
        </div>

        <!-- Report Period -->
        <div class="alert alert-info no-print mb-4">
            <i class="fas fa-calendar-alt me-2"></i>
            <strong>{{ __('general.report_period') }}:</strong>
            {{ \Carbon\Carbon::parse($fromDate)->format('d-M-Y') }}
            {{ __('general.to') }}
            {{ \Carbon\Carbon::parse($toDate)->format('d-M-Y') }}
        </div>

        <!-- Print Header (Only visible when printing) -->
        <div class="print-only mb-4">
            <div class="text-center">
                <h2 class="mb-2">{{ __('general.progress_report') }}</h2>
                <h4 class="text-muted mb-3">{{ $project->name }}</h4>
                <p><strong>{{ __('general.working_zone') }}:</strong> {{ $project->working_zone ?? __('general.all') }}
                </p>
                <p><strong>{{ __('general.report_period') }}:</strong>
                    {{ \Carbon\Carbon::parse($fromDate)->format('d-M-Y') }} {{ __('general.to') }}
                    {{ \Carbon\Carbon::parse($toDate)->format('d-M-Y') }}</p>
                <p><strong>{{ __('general.print_date') }}:</strong> {{ \Carbon\Carbon::now()->format('d-M-Y H:i') }}</p>
            </div>
            <hr>
        </div>

        <!-- Performance Indicators -->
        <div class="row no-print mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">{{ __('general.performance_indicators') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-4">
                            <div class="d-flex align-items-center">
                                <span class="key-color me-2" style="background-color: #dcfce7;"></span>
                                <span>{{ __('general.above_expected') }}</span>
                                <i class="fas fa-arrow-up text-success ms-2"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="key-color me-2" style="background-color: #fee2e2;"></span>
                                <span>{{ __('general.below_expected') }}</span>
                                <i class="fas fa-arrow-down text-danger ms-2"></i>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="key-color me-2" style="background-color: #fef3c7;"></span>
                                <span>{{ __('general.equal_expected') }}</span>
                                <i class="fas fa-equals text-warning ms-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Table -->
        <div class="card printable-area">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 progress-table">
                        <thead>
                            <tr class="table-header">
                                <th rowspan="2">SL</th>
                                <th rowspan="2">{{ __('general.activity_description') }}</th>
                                <th rowspan="2">{{ __('general.total_quantity') }}</th>
                                <th rowspan="2">{{ __('general.unit') }}</th>
                                <th colspan="4">{{ __('general.previous') }}</th>
                                <th colspan="4">{{ __('general.current') }}</th>
                                <th colspan="4">{{ __('general.completed') }}</th>
                                <th colspan="2">{{ __('general.remaining') }}</th>
                                <th rowspan="2">{{ __('general.target_completion_date') }}</th>
                            </tr>
                            <tr class="table-header">
                                <th class="prev-planned">{{ __('general.planned_qty') }}</th>
                                <th class="prev-planned-percent">{{ __('general.planned_percent') }}</th>
                                <th class="prev-actual">{{ __('general.actual_qty') }}</th>
                                <th class="prev-actual">{{ __('general.actual_percent') }}</th>

                                <th class="curr-planned">{{ __('general.planned_qty') }}</th>
                                <th class="curr-planned-percent">{{ __('general.planned_percent') }}</th>
                                <th class="curr-actual">{{ __('general.actual_qty') }}</th>
                                <th class="curr-actual">{{ __('general.actual_percent') }}</th>

                                <th class="comp-planned">{{ __('general.planned_qty') }}</th>
                                <th class="comp-planned-percent">{{ __('general.planned_percent') }}</th>
                                <th class="comp-actual">{{ __('general.actual_qty') }}</th>
                                <th class="comp-actual">{{ __('general.actual_percent') }}</th>

                                <th class="remaining-cell">{{ __('general.qty_remaining') }}</th>
                                <th class="remaining-cell">{{ __('general.percent_remaining') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($project->items as $index => $item)
                                @php
                                    // Today's date for current period calculations
$today = \Carbon\Carbon::today();
$fromDateObj = \Carbon\Carbon::parse($fromDate);
$toDateObj = \Carbon\Carbon::parse($toDate);

// Get progress data from daily progress form
// Previous: progress before from_date
$previousProgress =
    $item
        ->dailyProgress()
        ->where('progress_date', '<', $today->format('Y-m-d'))
        ->sum('quantity') ?? 0;

// Current: progress for today only (if today is within the selected period)
$currentProgress = 0;
if ($today->between($fromDateObj, $toDateObj)) {
    $currentProgress =
        $item
            ->dailyProgress()
            ->where('progress_date', $today->format('Y-m-d'))
            ->sum('quantity') ?? 0;
}

// Total completed until to_date
$totalCompleted =
    $item
        ->dailyProgress()
        ->where('progress_date', '<=', $toDate)
        ->sum('quantity') ?? 0;

$remaining = max($item->total_quantity - $totalCompleted, 0);

// Calculate planned values based on project timeline
$projectStartDate = \Carbon\Carbon::parse($project->start_date)->startOfDay();
$itemEndDate = $item->end_date ? \Carbon\Carbon::parse($item->end_date) : null;

// If no item end date, use project end date or calculate
if (!$itemEndDate) {
    $itemEndDate = $project->end_date
        ? \Carbon\Carbon::parse($project->end_date)
        : $projectStartDate
            ->copy()
            ->addDays(
                ceil(
                    $item->total_quantity / max($item->estimated_daily_qty ?? 1, 1),
                ),
            );
}

// Calculate total days for this item
$totalItemDays = $projectStartDate->diffInDays($itemEndDate) + 1;
$dailyPlannedQuantity =
    $totalItemDays > 0 ? $item->total_quantity / $totalItemDays : 0;

// Previous planned: from project start to from_date (exclusive)
$daysUntilFromDate = max($projectStartDate->diffInDays($fromDateObj) + 1, 0);

$plannedUntilFromDate = min(
    $daysUntilFromDate * $dailyPlannedQuantity,
    $item->total_quantity,
);

// Current planned: for today only (if within period)
$plannedToday = 0;
if (
    $today->between($fromDateObj, $toDateObj) &&
    $today->between($projectStartDate, $itemEndDate)
) {
    $plannedToday = $dailyPlannedQuantity;
}

// Completed planned: from project start to to_date (inclusive)
$daysUntilToDate = min(
    $projectStartDate->diffInDays($toDateObj) + 1,
    $totalItemDays,
);
$plannedTotalQuantity = min(
    $daysUntilToDate * $dailyPlannedQuantity,
    $item->total_quantity,
);

// Calculate percentages
$previousProgressPercentage = round(
    $item->total_quantity > 0
        ? min(round(($previousProgress / $item->total_quantity) * 100, 2), 100)
        : 0,
);

$currentProgressPercentage = round(
    $item->total_quantity > 0
        ? min(round(($currentProgress / $item->total_quantity) * 100, 2), 100)
        : 0,
);

$totalCompletedPercentage = round(
    $item->total_quantity > 0
        ? min(round(($totalCompleted / $item->total_quantity) * 100, 2), 100)
        : 0,
);

$remainingPercentage = round(
    $item->total_quantity > 0
        ? max(round(($remaining / $item->total_quantity) * 100, 2), 0)
        : 0,
);

$plannedUntilFromDatePercentage = round(
    $item->total_quantity > 0
        ? min(round(($plannedUntilFromDate / $item->total_quantity) * 100, 2), 100)
        : 0,
);

$plannedTodayPercentage = round(
    $item->total_quantity > 0
        ? min(round(($plannedToday / $item->total_quantity) * 100, 2), 100)
        : 0,
);

$plannedTotalPercentage = round(
    $item->total_quantity > 0
        ? min(round(($plannedTotalQuantity / $item->total_quantity) * 100, 2), 100)
        : 0,
);

// Performance comparison for current (today)
$currentQtyClass = match (true) {
    $currentProgress > $plannedToday => 'above-expected',
    $currentProgress < $plannedToday => 'below-expected',
    default => 'equal-expected',
};

$currentQtyIcon = match (true) {
    $currentProgress > $plannedToday => 'fa-arrow-up',
    $currentProgress < $plannedToday => 'fa-arrow-down',
    default => 'fa-equals',
};

$currentQtyColor = match (true) {
    $currentProgress > $plannedToday => 'text-success',
    $currentProgress < $plannedToday => 'text-danger',
    default => 'text-warning',
                                    };
                                @endphp

                                <tr>
                                    <td class="sl-cell">{{ $index + 1 }}</td>
                                    <td class="activity-cell">{{ $item->workItem->name }}</td>
                                    <td class="quantity-cell">{{ number_format($item->total_quantity, 2) }}</td>
                                    <td class="unit-cell">{{ strtoupper($item->workItem->unit) }}</td>

                                    <!-- Previous (until from_date) -->
                                    <td class="prev-planned">{{ number_format($plannedUntilFromDate, 2) }}</td>
                                    <td class="prev-planned-percent">{{ $plannedUntilFromDatePercentage }}%</td>
                                    <td class="prev-actual">{{ number_format($previousProgress, 2) }}</td>
                                    <td class="prev-actual">{{ $previousProgressPercentage }}%</td>

                                    <!-- Current (today only) -->
                                    <td class="curr-planned">{{ number_format($plannedToday, 2) }}</td>
                                    <td class="curr-planned-percent">{{ $plannedTodayPercentage }}%</td>
                                    <td class="curr-actual {{ $currentQtyClass }}">
                                        <div class="d-flex align-items-center justify-content-center">
                                            {{ number_format($currentProgress, 2) }}
                                            @if ($plannedToday > 0)
                                                <i class="fas {{ $currentQtyIcon }} {{ $currentQtyColor }} ms-1"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="curr-actual {{ $currentQtyClass }}">
                                        <div class="d-flex align-items-center justify-content-center">
                                            {{ $currentProgressPercentage }}%
                                            @if ($plannedToday > 0)
                                                <i class="fas {{ $currentQtyIcon }} {{ $currentQtyColor }} ms-1"></i>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Completed (total until to_date) -->
                                    <td class="comp-planned">{{ number_format($plannedTotalQuantity, 2) }}</td>
                                    <td class="comp-planned-percent">{{ $plannedTotalPercentage }}%</td>
                                    <td class="comp-actual">{{ number_format($totalCompleted, 2) }}</td>
                                    <td class="comp-actual">{{ $totalCompletedPercentage }}%</td>

                                    <!-- Remaining -->
                                    <td class="remaining-cell">{{ number_format($remaining, 2) }}</td>
                                    <td class="remaining-cell">{{ $remainingPercentage }}%</td>

                                    <!-- Target End Date from project creation form -->
                                    <td class="target-date-cell">
                                        @if ($item->end_date)
                                            {{ \Carbon\Carbon::parse($item->end_date)->format('d-M-y') }}
                                        @elseif($item->planned_end_date)
                                            {{ \Carbon\Carbon::parse($item->planned_end_date)->format('d-M-y') }}
                                        @else
                                            {{ __('general.na') }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- User Color Controls (Hidden when printing) -->
        <div class="no-print mb-4 p-3 border rounded">
            <h5>{{ __('general.customize_column_colors') }}</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-muted">{{ __('general.header_colors') }}</h6>
                    <table class="table table-borderless table-sm">
                        <tbody>
                            <tr>
                                <td><label>{{ __('general.sl_header') }}</label></td>
                                <td><input type="color" id="slHeaderColor" value="#fde68a"
                                        class="form-control form-control-color p-0"></td>
                                <td><label>{{ __('general.activity_header') }}</label></td>
                                <td><input type="color" id="activityHeaderColor" value="#fcd34d"
                                        class="form-control form-control-color p-0"></td>
                            </tr>
                            <tr>
                                <td><label>{{ __('general.previous_header') }}</label></td>
                                <td><input type="color" id="prevHeaderColor" value="#60a5fa"
                                        class="form-control form-control-color p-0"></td>
                                <td><label>{{ __('general.current_header') }}</label></td>
                                <td><input type="color" id="currHeaderColor" value="#a78bfa"
                                        class="form-control form-control-color p-0"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted">{{ __('general.cell_colors') }}</h6>
                    <table class="table table-borderless table-sm">
                        <tbody>
                            <tr>
                                <td><label>{{ __('general.previous_planned') }}</label></td>
                                <td><input type="color" id="prevPlannedColor" value="#fef9c3"
                                        class="form-control form-control-color p-0"></td>
                                <td><label>{{ __('general.previous_actual') }}</label></td>
                                <td><input type="color" id="prevActualColor" value="#dcfce7"
                                        class="form-control form-control-color p-0"></td>
                            </tr>
                            <tr>
                                <td><label>{{ __('general.current_planned') }}</label></td>
                                <td><input type="color" id="currPlannedColor" value="#ede9fe"
                                        class="form-control form-control-color p-0"></td>
                                <td><label>{{ __('general.current_actual') }}</label></td>
                                <td><input type="color" id="currActualColor" value="#dbeafe"
                                        class="form-control form-control-color p-0"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Print Styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
                font-size: 10px;
                line-height: 1.2;
                /* color: #000 !important;
                    background: white !important; */
                width: 100%;
            }

            .container-fluid {
                width: 100%;
                padding: 0 5px;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .progress-table {
                width: 100% !important;
                font-size: 8px !important;
                page-break-inside: auto;
                border-collapse: collapse;
            }

            .progress-table th,
            .progress-table td {
                padding: 3px 2px !important;
                border: 1px solid #000 !important;
                text-align: center;
                word-wrap: break-word;
            }

            .progress-table thead {
                display: table-header-group;
            }

            .progress-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
                margin: 0;
                padding: 0;
            }

            .printable-area {
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .table-responsive {
                overflow: visible !important;
                width: 100%;
            }

            /* تحسين للألوان عند الطباعة */
            .above-expected {
                /* background-color: #e6ffe6 !important; */
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }

            .below-expected {
                /* background-color: #ffe6e6 !important; */
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }

            .equal-expected {
                /* background-color: #ffffe6 !important; */
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }

            /* تنسيق رأس الجدول عند الطباعة */
            .table-header th {
                /* background-color: #f0f0f0 !important; */
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
                font-weight: bold;
            }

            /* إزالة أي تأثيرات غير ضرورية */
            .progress-table tbody tr:hover {
                transform: none !important;
                box-shadow: none !important;
            }

            /* تنسيق للعناوين عند الطباعة */
            .print-header {
                text-align: center;
                margin-bottom: 10px;
                padding-bottom: 5px;
                border-bottom: 1px solid #000;
            }

            .print-header h2 {
                font-size: 16px;
                margin: 0 0 5px 0;
            }

            .print-header h4 {
                font-size: 12px;
                margin: 0 0 5px 0;
            }

            .print-header p {
                font-size: 9px;
                margin: 2px 0;
            }

            /* تجنب تقسيم الصفوف بين صفحات */
            tr {
                page-break-inside: avoid;
            }

            /* اتجاه النص للطباعة */
            .activity-cell {
                text-align: right;
                font-size: 7px;
            }
        }


        /* Screen Styles */
        .print-only {
            display: none;
        }

        .progress-table th,
        .progress-table td {
            border: 1px solid #d1d5db;
            text-align: center;
            padding: 8px 6px;
            font-size: 0.85rem;
        }

        .progress-table tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .working-zone-display {
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #1e40af;
        }

        .activity-cell {
            text-align: right;
            padding-right: 10px;
        }

        .above-expected {
            background-color: #dcfce7 !important;
        }

        .below-expected {
            background-color: #fee2e2 !important;
        }

        .equal-expected {
            background-color: #fef3c7 !important;
        }

        .key-color {
            width: 20px;
            height: 20px;
            display: inline-block;
            border-radius: 4px;
        }

        /* Table header styling */
        .table-header {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .progress-table {
                font-size: 0.75rem;
            }

            .progress-table th,
            .progress-table td {
                padding: 4px 3px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Apply colors on load
            applyColors();

            // Add event listeners for color changes
            document.querySelectorAll('input[type="color"]').forEach(input => {
                input.addEventListener('input', applyColors);
            });
        });

        function applyColors() {
            const colors = {
                sl: document.getElementById('slColor')?.value || '#fef3c7',
                activity: document.getElementById('activityColor')?.value || '#fce7f3',
                totalQty: document.getElementById('totalQtyColor')?.value || '#e0f2fe',
                unit: document.getElementById('unitColor')?.value || '#d1fae5',
                prevPlanned: document.getElementById('prevPlannedColor').value,
                prevActual: document.getElementById('prevActualColor').value,
                currPlanned: document.getElementById('currPlannedColor').value,
                currActual: document.getElementById('currActualColor').value,
                compPlanned: document.getElementById('compPlannedColor')?.value || '#ffedd5',
                compActual: document.getElementById('compActualColor')?.value || '#fbcfe8',
                remaining: document.getElementById('remainingColor')?.value || '#f3f4f6',
                target: document.getElementById('targetColor')?.value || '#fde68a'
            };

            const headerColors = {
                sl: document.getElementById('slHeaderColor').value,
                activity: document.getElementById('activityHeaderColor').value,
                prev: document.getElementById('prevHeaderColor').value,
                curr: document.getElementById('currHeaderColor').value,
                comp: document.getElementById('compHeaderColor')?.value || '#fbbf24',
                remaining: document.getElementById('remainingHeaderColor')?.value || '#9ca3af',
                target: document.getElementById('targetHeaderColor')?.value || '#f472b6'
            };

            // Apply header colors
            document.querySelectorAll('.progress-table thead tr:first-child th').forEach((th, index) => {
                switch (index) {
                    case 0:
                        th.style.backgroundColor = headerColors.sl;
                        break;
                    case 1:
                        th.style.backgroundColor = headerColors.activity;
                        break;
                    case 2:
                        th.style.backgroundColor = headerColors.activity;
                        break;
                    case 3:
                        th.style.backgroundColor = headerColors.activity;
                        break;
                    case 4:
                    case 5:
                    case 6:
                    case 7:
                        th.style.backgroundColor = headerColors.prev;
                        break;
                    case 8:
                    case 9:
                    case 10:
                    case 11:
                        th.style.backgroundColor = headerColors.curr;
                        break;
                    case 12:
                    case 13:
                    case 14:
                    case 15:
                        th.style.backgroundColor = headerColors.comp;
                        break;
                    case 16:
                    case 17:
                        th.style.backgroundColor = headerColors.remaining;
                        break;
                    case 18:
                        th.style.backgroundColor = headerColors.target;
                        break;
                }
            });

            // Apply cell colors
            document.querySelectorAll('.sl-cell').forEach(el => el.style.backgroundColor = colors.sl);
            document.querySelectorAll('.activity-cell').forEach(el => el.style.backgroundColor = colors.activity);
            document.querySelectorAll('.quantity-cell').forEach(el => el.style.backgroundColor = colors.totalQty);
            document.querySelectorAll('.unit-cell').forEach(el => el.style.backgroundColor = colors.unit);
            document.querySelectorAll('.prev-planned').forEach(el => el.style.backgroundColor = colors.prevPlanned);
            document.querySelectorAll('.prev-actual').forEach(el => el.style.backgroundColor = colors.prevActual);
            document.querySelectorAll('.curr-planned').forEach(el => el.style.backgroundColor = colors.currPlanned);
            document.querySelectorAll('.curr-actual').forEach(el => el.style.backgroundColor = colors.currActual);
            document.querySelectorAll('.comp-planned').forEach(el => el.style.backgroundColor = colors.compPlanned);
            document.querySelectorAll('.comp-actual').forEach(el => el.style.backgroundColor = colors.compActual);
            document.querySelectorAll('.remaining-cell').forEach(el => el.style.backgroundColor = colors.remaining);
            document.querySelectorAll('.target-date-cell').forEach(el => el.style.backgroundColor = colors.target);
        }

        // Print function
        function printReport() {
            window.print();
        }
    </script>
@endsection
