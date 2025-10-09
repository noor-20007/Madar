@extends('layouts.app')

@section('title', __('general.dashboard'))

@section('content')
    <style>
        :root {
            --main-bg: #f8f9fa;
            --card-bg: #ffffff;
            --primary: #4361ee;
            --primary-light: #4895ef;
            --primary-gradient: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --secondary: #6c757d;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #e63946;
            --info: #560bad;
            --purple: #7209b7;
            --blue: #3a0ca3;
            --dark: #212529;
            --text-main: #212529;
            --text-light: #6c757d;
            --text-white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.12);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s ease;
            --header-height: 280px;
        }

        /* RTL Support */
        [dir="rtl"] {
            --text-direction: rtl;
        }

        [dir="ltr"] {
            --text-direction: ltr;
        }

        body {
            background: #f5f7fa;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.6;
        }

        .dashboard-header {
            background: var(--primary-gradient);
            padding: 2.5rem 0;
            margin-bottom: 2.5rem;
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
            color: white;
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(-5deg);
        }

        .dashboard-header-title {
            font-weight: 800;
            margin: 0;
            font-size: 2.5rem;
            letter-spacing: -0.5px;
            position: relative;
        }

        .dashboard-header-subtitle {
            font-weight: 400;
            opacity: 0.9;
            font-size: 1.1rem;
            margin-top: 0.75rem;
            position: relative;
        }

        .stats-card {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            padding: 1.75rem;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
            border: none;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .stats-card .icon {
            position: absolute;
            top: 1.5rem;
            inset-inline-end: 1.5rem;
            font-size: 2.5rem;
            opacity: 0.15;
            color: var(--primary);
            transition: var(--transition);
        }

        .stats-card:hover .icon {
            opacity: 0.2;
            transform: scale(1.1);
        }

        .stats-card .value {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 1rem 0 0.5rem;
            color: var(--primary);
            letter-spacing: -1px;
        }

        .stats-card .label {
            font-size: 0.95rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-card .footer {
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            padding-top: 1.25rem;
            margin-top: 1.25rem;
            font-size: 0.9rem;
        }

        .stats-card .footer a {
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            font-weight: 600;
        }

        .stats-card .footer a:hover {
            color: var(--purple);
            gap: 0.75rem;
        }

        .progress-container {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .progress-container:hover {
            box-shadow: var(--shadow-md);
        }

        .progress-circle-container {
            position: relative;
            width: 160px;
            height: 160px;
            margin: 0 auto 1.5rem;
        }

        .progress-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: conic-gradient(var(--primary) 0% var(--p), #e9ecef var(--p) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: inset 0 0 0 10px rgba(67, 97, 238, 0.1);
        }

        .progress-circle::before {
            content: '';
            position: absolute;
            width: 82%;
            height: 82%;
            background: var(--card-bg);
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .progress-circle .value {
            position: relative;
            z-index: 1;
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }

        .chart-container {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            padding: 1.75rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .chart-container:hover {
            box-shadow: var(--shadow-md);
        }

        .chart-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--primary);
        }

        .filter-section {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            padding: 1.75rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .filter-section:hover {
            box-shadow: var(--shadow-md);
        }

        .filter-section label {
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--text-main);
            font-size: 0.95rem;
        }

        .form-select {
            border-radius: var(--radius-sm);
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .btn-filter {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-sm);
            font-weight: 600;
            transition: var(--transition);
            /* height: 100%;
                    width: 100%; */
            box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.25);
        }

        .btn-filter:active {
            transform: translateY(0);
        }

        .table-container {
            background: var(--card-bg);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .table-container:hover {
            box-shadow: var(--shadow-md);
        }

        .table th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            padding: 1.25rem;
            border: none;
            font-size: 0.95rem;
            text-align: start;
        }

        .table td {
            padding: 1.25rem;
            vertical-align: middle;
            border-color: #f1f3f6;
            font-size: 0.95rem;
        }

        .table tr {
            transition: var(--transition);
        }

        .table tr:hover {
            background-color: rgba(67, 97, 238, 0.03);
        }

        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 100px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .bg-active {
            background-color: rgba(58, 179, 113, 0.15);
            color: var(--success);
        }

        .bg-completed {
            background-color: rgba(111, 66, 193, 0.15);
            color: var(--purple);
        }

        .bg-pending {
            background-color: rgba(255, 193, 7, 0.15);
            color: var(--warning);
        }

        .progress {
            height: 10px;
            border-radius: 100px;
            background: #f1f3f9;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 100px;
            background: var(--primary-gradient);
            transition: width 0.8s ease;
        }

        .date-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 0.75rem 1.25rem;
            border-radius: 100px;
            font-size: 0.95rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* RTL specific adjustments */
        [dir="rtl"] .stats-card {
            border-left: none;
            border-right: 4px solid var(--primary);
        }

        [dir="rtl"] .stats-card .footer a {
            flex-direction: row-reverse;
        }

        [dir="rtl"] .chart-title {
            flex-direction: row-reverse;
        }

        /* Loading animation improvements */
        .loading-spinner {
            display: inline-block;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive improvements */
        @media (max-width: 992px) {
            .dashboard-header {
                padding: 2rem 0;
            }

            .dashboard-header-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            :root {
                --header-height: 240px;
            }

            .dashboard-header {
                padding: 1.75rem 0;
                margin-bottom: 2rem;
            }

            .dashboard-header-title {
                font-size: 1.75rem;
            }

            .dashboard-header-subtitle {
                font-size: 1rem;
            }

            .stats-card {
                padding: 1.5rem;
            }

            .stats-card .value {
                font-size: 2rem;
            }

            .progress-circle-container {
                width: 140px;
                height: 140px;
            }

            .progress-circle .value {
                font-size: 1.75rem;
            }

            .filter-section .row.g-3 {
                row-gap: 1rem;
            }

            .btn-filter {
                margin-top: 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .dashboard-header {
                text-align: center;
                padding: 1.5rem 0;
            }

            .date-badge {
                margin-top: 1rem;
                justify-content: center;
            }

            .stats-card .icon {
                font-size: 2rem;
            }

            .chart-container,
            .filter-section {
                padding: 1.5rem;
            }

            .table th,
            .table td {
                padding: 1rem 0.75rem;
            }
        }

        /* Print styles */
        @media print {
            .dashboard-header {
                background: #fff !important;
                color: #000 !important;
                box-shadow: none !important;
            }

            .stats-card,
            .chart-container,
            .filter-section,
            .table-container {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                page-break-inside: avoid;
            }
        }
    </style>

    @can('dashboard-view')
        <div class="dashboard-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="dashboard-header-title">{{ __('general.dashboard_title') }}</h1>
                        <p class="dashboard-header-subtitle">{{ __('general.dashboard_subtitle') }}</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="date-badge">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span  id="current-date">{{ now()->format('d-m-Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mb-5">
            <!-- Filters Section -->
            <div class="filter-section">
                <div class="filter-section">
                    <form action="{{ route('dashboard') }}" method="GET" id="filterForm">
                        <div class="row g-3">
                            <!-- فلتر الحالة -->
                            <div class="col-md-2">
                                <label for="status" class="form-label">{{ __('general.status') }}</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                                        {{ __('general.all') }}</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                        {{ __('general.active') }}</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                        {{ __('general.completed') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                        {{ __('general.pending') }}</option>
                                </select>
                            </div>

                            <!-- فلتر الموظف -->
                            <div class="col-md-2">
                                <label for="employee_id" class="form-label">{{ __('general.employee') }}</label>
                                <select name="employee_id" id="employee_id" class="form-select">
                                    <option value="">{{ __('general.select_employee') }}</option>
                                    @foreach ($teamMembers as $member)
                                        <option value="{{ $member->id }}"
                                            {{ request('employee_id') == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- فلتر نوع المشروع -->
                            <div class="col-md-2">
                                <label for="type_id" class="form-label">{{ __('general.project__type') }}</label>
                                <select name="type_id" id="type_id" class="form-select">
                                    <option value="">{{ __('general.select_type') }}</option>
                                    @foreach ($projectTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- فلتر المشروع -->
                            <div class="col-md-2">
                                <label for="project_id" class="form-label">{{ __('general.project') }}</label>
                                <select name="project_id" id="project_id" class="form-select">
                                    <option value="">{{ __('general.select_project') }}</option>
                                    @foreach ($allProjects as $proj)
                                        <option value="{{ $proj->id }}"
                                            {{ request('project_id') == $proj->id ? 'selected' : '' }}>
                                            {{ $proj->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- فلتر البند -->
                            <div class="col-md-2">
                                <label for="item_id" class="form-label">{{ __('general.item') }}</label>
                                <select name="item_id" id="item_id" class="form-select">
                                    <option value="">{{ __('general.select_item') }}</option>
                                    @foreach ($allItems as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- فلتر النطاق الزمني -->
                            <div class="col-md-2">
                                <label for="date_range" class="form-label">{{ __('general.date_range') }}</label>
                                <input type="number" name="date_range" id="date_range" class="form-control"
                                    placeholder="{{ __('general.last_x_days') }}" value="{{ request('date_range') }}">
                            </div>

                            <!-- زر التطبيق -->
                            <div class="col-md-12 text-end mt-3">
                                <button type="submit" class="btn btn-filter" id="applyFilters">
                                    <i class="fas fa-filter me-2"></i>{{ __('general.apply_filters') }}
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary ms-2">
                                    <i class="fas fa-times me-2"></i>{{ __('general.reset') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>


            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-4">
                    <div class="stats-card">
                        <i class="fas fa-box icon"></i>
                        <div class="label">{{ __('general.total_employees') }}</div>
                        <div class="value" id="itemsCount">{{$teamMembersCount }}</div>
                        <div class="footer">
                            <a href="{{ route('employees.index') }}">
                                {{ __('general.view_all') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-4">
                    <div class="stats-card">
                        <i class="fas fa-calendar-day icon"></i>
                        <div class="label">{{ __('general.daily_forms') }}</div>
                        <div class="value" id="dailyFormsCount">{{ $dailyFormsCount }}</div>
                        <div class="footer">
                            <a href="{{ route('daily-progress.create') }}">
                                {{ __('general.view_all') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div> --}}
                <div class="col-md-4">
                    <div class="stats-card">
                        <i class="fas fa-project-diagram icon"></i>
                        <div class="label">{{ __('general.total_projects') }}</div>
                        <div class="value" id="projectsCount">{{ $projectsCount }}</div>
                        <div class="footer">
                            <a href="{{ route('projects.index') }}">
                                {{ __('general.view_all') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overall Progress -->
            <div class="row" >
                <div class="col-12 h-25" >
                    <div class="progress-container">
                        <h3 class="label">{{ __('general.overall_progress') }}</h3>
                        <div class="progress-circle-container">
                            <div class="progress-circle" style="--p: {{ $progress }}%;">
                                <span class="value">{{ $progress }}%</span>
                            </div>
                        </div>
                        <p class="mb-0">{{ __('general.completed_of_all_projects') }}</p>
                    </div>
                </div>
            </div>

            <!-- Planned vs Actual Progress Chart -->
            <div class="row" >
                <div class="col-12">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-chart-line"></i>
                            {{ __('general.planned_vs_actual_progress') }}
                        </div>
                        <canvas id="plannedVsActualChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-chart-bar"></i>
                            {{ __('general.project_progress') }}
                        </div>
                        <canvas id="projectProgressChart" height="250"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-chart-pie"></i>
                            {{ __('general.project_status_distribution') }}
                        </div>
                        <canvas id="projectStatusChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Projects Table -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-container p-0">
                        <div class="chart-title p-3 border-bottom">
                            <i class="fas fa-table"></i>
                            {{ __('general.projects_overview') }}
                        </div>
                        <div class="table-container">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('general.project_name') }}</th>
                                            {{-- <th>{{ __('general.team_leader') }}</th> --}}
                                            <th>{{ __('general.start_date') }}</th>
                                            <th>{{ __('general.deadline') }}</th>
                                            <th>{{ __('general.progress') }}</th>
                                            <th>{{ __('general.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="projectsTableBody">
                                        @foreach ($projects as $project)
                                            <tr>
                                                <td class="fw-semibold">{{ $project->name }}</td>
                                                {{-- <td>{{ $project->leader->name ?? '—' }}</td> --}}
                                                <td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '—' }}
                                                </td>
                                                <td>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '—' }}
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress flex-grow-1 me-2">
                                                            <div class="progress-bar"
                                                                style="width: {{ $project->progress }}%">
                                                            </div>
                                                        </div>
                                                        <small class="fw-semibold">{{ $project->progress }}%</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-status
                                                    @if ($project->status == 'active') bg-active
                                                    @elseif($project->status == 'completed') bg-completed
                                                    @else bg-pending @endif">
                                                        {{ __("general.{$project->status}") }}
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
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize charts with initial data
                const progressCtx = document.getElementById('projectProgressChart').getContext('2d');
                const statusCtx = document.getElementById('projectStatusChart').getContext('2d');
                const plannedVsActualCtx = document.getElementById('plannedVsActualChart').getContext('2d');

                let progressChart = new Chart(progressCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($projectProgressData['labels']),
                        datasets: [{
                            label: '{{ __('general.percentage_completed') }}',
                            data: @json($projectProgressData['data']),
                            backgroundColor: 'rgba(74, 108, 247, 0.7)',
                            borderColor: 'rgba(74, 108, 247, 1)',
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: '{{ __('general.project_completion_status') }}',
                                font: {
                                    size: 16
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
                                    }
                                }
                            }
                        }
                    }
                });

                let statusChart = new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: [
                            '{{ __('general.active') }}',
                            '{{ __('general.completed') }}',
                            '{{ __('general.pending') }}'
                        ],
                        datasets: [{
                            data: @json($projectStatusData),
                            backgroundColor: [
                                'rgba(58, 179, 113, 0.7)',
                                'rgba(111, 66, 193, 0.7)',
                                'rgba(255, 193, 7, 0.7)'
                            ],
                            borderColor: [
                                'rgba(58, 179, 113, 1)',
                                'rgba(111, 66, 193, 1)',
                                'rgba(255, 193, 7, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        },
                        cutout: '60%'
                    }
                });

                // Planned vs Actual Chart
                let plannedVsActualChart = new Chart(plannedVsActualCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($plannedVsActualData['labels']),
                        datasets: [
                            {
                                label: '{{ __('general.planned_progress') }}',
                                data: @json($plannedVsActualData['planned']),
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1,
                                borderRadius: 4
                            },
                            {
                                label: '{{ __('general.actual_progress') }}',
                                data: @json($plannedVsActualData['actual']),
                                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1,
                                borderRadius: 4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: '{{ __('general.planned_vs_actual_comparison') }}',
                                font: {
                                    size: 16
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
                                    }
                                }
                            }
                        }
                    }
                });

                // Filter form submission
                document.getElementById('filterForm').addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Show loading state
                    const button = document.getElementById('applyFilters');
                    const originalText = button.innerHTML;
                    button.innerHTML =
                        '<span class="loading-spinner me-2"></span> {{ __('general.filtering') }}';
                    button.disabled = true;

                    // Collect form data
                    const formData = new FormData(this);
                    const params = new URLSearchParams(formData);

                    // Send AJAX request
                    fetch('{{ route('dashboard') }}?' + params.toString(), {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.error) {
                                throw new Error(data.message);
                            }
                            
                            // Update stats cards
                            document.getElementById('itemsCount').textContent = data.itemsCount;
                            if (document.getElementById('dailyFormsCount')) {
                                document.getElementById('dailyFormsCount').textContent = data.dailyFormsCount;
                            }
                            document.getElementById('projectsCount').textContent = data.projectsCount;

                            // Update progress circle
                            const progressCircle = document.querySelector('.progress-circle');
                            progressCircle.style.setProperty('--p', data.progress + '%');
                            document.querySelector('.progress-circle .value').textContent = data.progress +
                                '%';

                            // Update charts
                            progressChart.data.labels = data.projectProgressData.labels;
                            progressChart.data.datasets[0].data = data.projectProgressData.data;
                            progressChart.update();

                            statusChart.data.datasets[0].data = data.projectStatusData;
                            statusChart.update();

                            // Update planned vs actual chart
                            plannedVsActualChart.data.labels = data.plannedVsActualData.labels;
                            plannedVsActualChart.data.datasets[0].data = data.plannedVsActualData.planned;
                            plannedVsActualChart.data.datasets[1].data = data.plannedVsActualData.actual;
                            plannedVsActualChart.update();

                            // Update projects table
                            let tableBody = '';
                            data.projects.forEach(project => {
                                tableBody += `
                        <tr>
                            <td class="fw-semibold">${project.name}</td>
                            <td>${project.start_date ? new Date(project.start_date).toLocaleDateString() : '—'}</td>
                            <td>${project.end_date ? new Date(project.end_date).toLocaleDateString() : '—'}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2">
                                        <div class="progress-bar" style="width: ${project.progress}%"></div>
                                    </div>
                                    <small class="fw-semibold">${project.progress}%</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-status ${getStatusClass(project.status)}">
                                    ${getStatusText(project.status)}
                                </span>
                            </td>
                        </tr>
                    `;
                            });
                            document.getElementById('projectsTableBody').innerHTML = tableBody;

                            // Update URL without reloading page
                            window.history.replaceState({}, '', '{{ route('dashboard') }}?' + params
                                .toString());

                            // Restore button state
                            button.innerHTML = originalText;
                            button.disabled = false;
                        })
                        .catch(error => {
                            console.error('Filter Error:', error);
                            button.innerHTML = originalText;
                            button.disabled = false;
                            alert('An error occurred while filtering: ' + error.message);
                        });
                });

                function getStatusClass(status) {
                    switch (status) {
                        case 'active':
                            return 'bg-active';
                        case 'completed':
                            return 'bg-completed';
                        case 'pending':
                            return 'bg-pending';
                        default:
                            return '';
                    }
                }

                function getStatusText(status) {
                    switch (status) {
                        case 'active':
                            return '{{ __('general.active') }}';
                        case 'completed':
                            return '{{ __('general.completed') }}';
                        case 'pending':
                            return '{{ __('general.pending') }}';
                        default:
                            return status;
                    }
                }

                // Update current date with locale format
                function updateCurrentDate() {
                    const now = new Date();
                    const options = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    document.getElementById('current-date').textContent = now.toLocaleDateString(
                        '{{ app()->getLocale() }}', options);
                }

                updateCurrentDate();
            });
        </script>
    @endcan
@endsection
