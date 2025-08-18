@extends('layouts.app')

@section('title', __('general.project_dashboard'))

@section('content')
<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --success: #27ae60;
        --warning: #f39c12;
        --danger: #e74c3c;
        --light: #ecf0f1;
        --dark: #34495e;
        --purple: #9b59b6;
        --pink: #e84393;
        --teal: #1abc9c;
    }

    .project-dashboard {
        background-color: #f8f9fa;
        font-family: 'Tajawal', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-header {
        background: linear-gradient(135deg, var(--primary), var(--dark));
        color: white;
        padding: 1.5rem 0;
        border-bottom: 4px solid var(--secondary);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-card {
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        border: none;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-card .card-body {
        display: flex;
        align-items: center;
        padding: 20px;
    }

    .stat-icon {
        font-size: 2.2rem;
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-left: 15px;
        flex-shrink: 0;
    }

    .chart-container {
        position: relative;
        height: 300px;
    }

    .progress-container {
        background: white;
        border-radius: 10px;
        padding: 18px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .progress-bar-animated {
        position: relative;
        overflow: visible;
        border-radius: 10px;
        height: 24px;
    }

    .progress-bar-animated::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
        animation: progressGlow 2s infinite;
        border-radius: 10px;
    }

    @keyframes progressGlow {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .progress-label {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-weight: 700;
        font-size: 1.1rem;
        color: white;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .section-title {
        position: relative;
        padding-bottom: 12px;
        margin-bottom: 20px;
        font-weight: 700;
        color: var(--dark);
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--secondary);
        border-radius: 3px;
    }

    .status-badge {
        padding: 6px 15px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
    }

    .pivot-highlight {
        background-color: rgba(52, 152, 219, 0.1);
        font-weight: 600;
    }

    .pivot-highlight td {
        border-top: 2px solid var(--secondary);
        border-bottom: 2px solid var(--secondary);
    }

    .timeline-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .timeline-item {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        border-left: 3px solid var(--success);
        position: relative;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        top: 15px;
        left: -8px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--success);
        border: 3px solid white;
    }

    .timeline-date {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
    }

    /* RTL adjustments */
    body[dir="rtl"] .stat-icon {
        margin-right: 15px;
        margin-left: 0;
    }

    body[dir="rtl"] .progress-bar-animated::after {
        animation: progressGlowRTL 2s infinite;
    }

    @keyframes progressGlowRTL {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }

    body[dir="rtl"] .section-title::after {
        left: auto;
        right: 0;
    }

    body[dir="rtl"] .timeline-item {
        border-left: none;
        border-right: 3px solid var(--success);
    }

    body[dir="rtl"] .timeline-item::before {
        left: auto;
        right: -8px;
    }
</style>

<div class="project-dashboard">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-center text-md-start mb-3 mb-md-0">
                    <h1 class="h3 mb-1">{{ __('general.project_dashboard') }}</h1>
                    <p class="mb-0">{{ __('general.project') }}: {{ $project->name }}</p>
                </div>
                <div class="text-center text-md-end">
                    <span class="badge bg-success status-badge">
                        @if($project->status == 'active')
                            {{ __('general.active') }}
                        @elseif($project->status == 'completed')
                            {{ __('general.completed') }}
                        @else
                            {{ __('general.suspended') }}
                        @endif
                    </span>
                    <div class="mt-2">
                        <small>{{ __('general.last_updated') }}: {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Stats Overview -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card card bg-light h-100">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary text-white">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="card-title text-muted mb-1">{{ __('general.work_items') }}</h5>
                                <h3 class="mb-0">{{ count($project->items) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card card bg-light h-100">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="card-title text-muted mb-1">{{ __('general.overall_progress') }}</h5>
                                <h3 class="mb-0">{{ number_format($overallProgress, 1) }}%</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card card bg-light h-100">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning text-white">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="card-title text-muted mb-1">{{ __('general.days_remaining') }}</h5>
                                <h3 class="mb-0">
                                    @if($project->end_date)
                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($project->end_date)) }}
                                    @else
                                        {{ __('general.not_specified') }}
                                    @endif
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card card bg-light h-100">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ms-3">
                                <h5 class="card-title text-muted mb-1">{{ __('general.days_passed') }}</h5>
                                <h3 class="mb-0">
                                    @if($project->start_date)
                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($project->start_date)) }}
                                    @else
                                        {{ __('general.not_specified') }}
                                    @endif
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h4 class="section-title">{{ __('general.project_progress_overview') }}</h4>
                        <div class="chart-container">
                            <canvas id="progressChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h4 class="section-title">{{ __('general.progress_distribution') }}</h4>
                        <div class="chart-container">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Items Section -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="section-title mb-0">{{ __('general.work_items_summary') }}</h4>
                            <span class="badge bg-primary">{{ count($project->items) }} {{ __('general.items') }}</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('general.work_item') }}</th>
                                        <th class="text-end">{{ __('general.progress') }}</th>
                                        <th class="text-end">{{ __('general.completed') }}</th>
                                        <th class="text-end">{{ __('general.remaining') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($project->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $item->workItem->name }}</div>
                                            <div class="progress mt-2" style="height: 8px;">
                                                <div class="progress-bar
                                                    @if($item->completion_percentage >= 80) bg-success
                                                    @elseif($item->completion_percentage >= 50) bg-primary
                                                    @elseif($item->completion_percentage >= 30) bg-warning
                                                    @else bg-danger
                                                    @endif"
                                                    role="progressbar"
                                                    style="width: {{ $item->completion_percentage }}%">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-end align-middle">{{ number_format($item->completion_percentage, 1) }}%</td>
                                        <td class="text-end align-middle">{{ number_format($item->completed_quantity) }} {{ $item->workItem->unit }}</td>
                                        <td class="text-end align-middle">{{ number_format($item->remaining_quantity) }} {{ $item->workItem->unit }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-group-divider">
                                    <tr class="pivot-highlight">
                                        <td><strong>{{ __('general.total') }}</strong></td>
                                        <td class="fw-bold text-end">{{ number_format($overallProgress, 1) }}%</td>
                                        <td class="text-end">{{ number_format($project->items->sum('completed_quantity')) }}</td>
                                        <td class="text-end">{{ number_format($project->items->sum('remaining_quantity')) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="section-title mb-0">{{ __('general.daily_progress_record') }}</h4>
                            <span class="badge bg-info">{{ $project->dailyProgress->count() }} {{ __('general.records') }}</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('general.date') }}</th>
                                        <th>{{ __('general.contact_person') }}</th>
                                        <th>{{ __('general.work_item') }}</th>
                                        <th class="text-end">{{ __('general.quantity') }}</th>
                                        <th class="text-center">{{ __('general.percentage') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($project->dailyProgress->sortByDesc('progress_date')->take(5) as $progress)
                                    <tr>
                                        <td class="fw-bold">{{ \Carbon\Carbon::parse($progress->progress_date)->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $progress->employee->name }}</span>
                                        </td>
                                        <td class="small">{{ $progress->projectItem->workItem->name }}</td>
                                        <td class="text-end">{{ number_format($progress->quantity) }} {{ $progress->projectItem->workItem->unit }}</td>
                                        <td class="text-center">
                                            <span class="badge
                                                @php
                                                    $percent = ($progress->quantity / $progress->projectItem->total_quantity) * 100;
                                                    if($percent >= 10) echo 'bg-success';
                                                    elseif($percent >= 5) echo 'bg-primary';
                                                    else echo 'bg-warning';
                                                @endphp
                                            ">
                                                {{ number_format($percent, 1) }}%
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Items Progress Bars -->
        <div class="card stat-card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="section-title mb-1">{{ __('general.work_items_progress') }}</h4>
                        <p class="text-muted mb-0">{{ __('general.detailed_progress_each_item') }}</p>
                    </div>
                    <div class="badge bg-purple">{{ __('general.visual_progress') }}</div>
                </div>

                <div class="row">
                    @foreach($project->items as $item)
                    <div class="col-md-6">
                        <div class="progress-container">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="fw-bold">{{ $item->workItem->name }}</span>
                                    <span class="badge bg-light text-dark ms-2">{{ $item->workItem->unit }}</span>
                                </div>
                                <span class="fw-bold">{{ number_format($item->completion_percentage, 1) }}%</span>
                            </div>
                            <div class="progress" style="position: relative;">
                                <div class="progress-bar
                                    @if($item->completion_percentage >= 80) bg-success
                                    @elseif($item->completion_percentage >= 50) bg-primary
                                    @elseif($item->completion_percentage >= 30) bg-warning
                                    @else bg-danger
                                    @endif
                                    progress-bar-animated"
                                    role="progressbar"
                                    style="width: {{ $item->completion_percentage }}%">
                                </div>
                                <div class="progress-label">{{ number_format($item->completion_percentage, 1) }}%</div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 text-muted small">
                                <span>{{ __('general.completed') }}: {{ number_format($item->completed_quantity) }}</span>
                                <span>{{ __('general.remaining') }}: {{ number_format($item->remaining_quantity) }}</span>
                                <span>{{ __('general.total') }}: {{ number_format($item->total_quantity) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Project Timeline -->
        <div class="card stat-card mb-4">
            <div class="card-body">
                <h4 class="section-title">{{ __('general.project_timeline') }}</h4>
                <p class="text-muted mb-4">{{ __('general.key_dates_milestones') }}</p>

                <div class="timeline-container">
                    <div class="timeline-item">
                        <div class="timeline-date">{{ __('general.start_date') }}</div>
                        <div class="fw-bold">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : __('general.not_specified') }}</div>
                        <div class="text-muted small">{{ __('general.project_kickoff') }}</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">{{ __('general.mid_point') }}</div>
                        @if($project->start_date && $project->end_date)
                            @php
                                $midDate = \Carbon\Carbon::parse($project->start_date)
                                    ->addDays(\Carbon\Carbon::parse($project->start_date)
                                    ->diffInDays(\Carbon\Carbon::parse($project->end_date)) / 2);
                            @endphp
                            <div class="fw-bold">{{ $midDate->format('Y-m-d') }}</div>
                        @else
                            <div class="fw-bold">{{ __('general.not_specified') }}</div>
                        @endif
                        <div class="text-muted small">{{ __('general.expected_50_completion') }}</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">{{ __('general.current_date') }}</div>
                        <div class="fw-bold">{{ \Carbon\Carbon::now()->format('Y-m-d') }}</div>
                        <div class="text-muted small">{{ __('general.progress') }}: {{ number_format($overallProgress, 1) }}%</div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-date">{{ __('general.end_date') }}</div>
                        <div class="fw-bold">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : __('general.not_specified') }}</div>
                        <div class="text-muted small">{{ __('general.expected_completion') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project & Client Information -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h4 class="section-title">{{ __('general.project_information') }}</h4>
                        <p class="mb-4">{{ $project->description }}</p>

                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ __('general.start_date') }}:</strong>
                                    <span>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : __('general.not_specified') }}</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ __('general.end_date') }}:</strong>
                                    <span>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : __('general.not_specified') }}</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ __('general.project_duration') }}:</strong>
                                    <span>
                                        @if($project->start_date && $project->end_date)
                                            {{ \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date)) }} {{ __('general.days') }}
                                        @else
                                            {{ __('general.not_specified') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ __('general.working_zone') }}:</strong>
                                    <span>{{ $project->working_zone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h4 class="section-title">{{ __('general.client_information') }}</h4>

                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-light p-3 rounded-circle me-3">
                                <i class="fas fa-building fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">{{ $project->client->name }}</h5>
                                <p class="text-muted mb-0">{{ $project->client->contact_person }}</p>
                            </div>
                        </div>

                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-phone me-3 text-success"></i>
                                    <span>{{ $project->client->phone }}</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope me-3 text-info"></i>
                                    <span>{{ $project->client->email }}</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt me-3 text-danger"></i>
                                    <span>{{ $project->client->address ?? __('general.not_specified') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Charts initialization remains the same as in your original code
    const overallProgress = {{ $overallProgress }};
    const workItems = {!! json_encode($project->items->map(function($item) {
        return $item->workItem->name;
    })) !!};
    const completionPercentages = {!! json_encode($project->items->map(function($item) {
        return $item->completion_percentage;
    })) !!};

    const todayProgressPercentages = {!! json_encode($project->items->map(function($item) {
        $todayProgress = $item->dailyProgress
            ->where('progress_date', \Carbon\Carbon::today()->toDateString())
            ->sum('quantity');

        return $item->total_quantity > 0
            ? ($todayProgress / $item->total_quantity) * 100
            : 0;
    })) !!};

    // Bar Chart
    const progressCtx = document.getElementById('progressChart').getContext('2d');
    const progressChart = new Chart(progressCtx, {
        type: 'bar',
        data: {
            labels: workItems,
            datasets: [
                {
                    label: '{{ __('general.total_progress') }}',
                    data: completionPercentages,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                    barThickness: 30
                },
                {
                    label: '{{ __('general.todays_progress') }}',
                    data: todayProgressPercentages,
                    backgroundColor: 'rgba(46, 204, 113, 0.7)',
                    borderColor: 'rgba(46, 204, 113, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                    barThickness: 30
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            family: 'Tajawal'
                        },
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y.toFixed(1) + '%';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        },
                        font: {
                            family: 'Tajawal'
                        }
                    },
                    title: {
                        display: true,
                        text: '{{ __('general.progress_percentage') }}',
                        font: {
                            family: 'Tajawal',
                            size: 14
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Tajawal'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Donut Chart
    const donutCtx = document.getElementById('donutChart').getContext('2d');
    const donutChart = new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['{{ __('general.completed') }}', '{{ __('general.remaining') }}'],
            datasets: [{
                data: [overallProgress, 100 - overallProgress],
                backgroundColor: [
                    'rgba(46, 204, 113, 0.8)',
                    'rgba(231, 76, 60, 0.8)'
                ],
                borderColor: [
                    'rgba(46, 204, 113, 1)',
                    'rgba(231, 76, 60, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 14,
                            family: 'Tajawal'
                        },
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed.toFixed(1) + '%';
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });
</script>
@endsection
