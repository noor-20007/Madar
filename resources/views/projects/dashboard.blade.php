@extends('layouts.app')

@section('title', __('general.project_dashboard'))

@section('content')

@if(!$project)
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i> {{ __('general.project_not_found') }}
</div>
@php
return;
@endphp
@endif
<style>
    .project-dashboard {
        /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-container {
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        margin: 20px;
        overflow: hidden;
    }

    .dashboard-header {
        padding: 2rem;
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
        background: rgba(255, 255, 255, 0.05);
        transform: rotate(-5deg);
    }

    .stat-card {
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .progress-ring {
        width: 100px;
        height: 100px;
        position: relative;
    }

    .progress-ring-circle {
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }

    .chart-container {
        position: relative;
        height: 300px;
        margin: 1rem 0;
    }

    .timeline-item {
        position: relative;
        padding-left: 2rem;
        margin-bottom: 2rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .timeline-item::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 12px;
        width: 2px;
        height: calc(100% + 1rem);
        background: #e5e7eb;
    }

    .timeline-item:last-child::after {
        display: none;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .employee-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .gradient-text {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .actions-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .action-btn {
        margin: 0.25rem;
        transition: all 0.3s ease;
    }

    .action-btn:hover {
        transform: translateY(-2px);
    }

    .client-info-card,
    .employees-info-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .employee-performance {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #eee;
    }

    .employee-performance:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .performance-bar {
        height: 8px;
        border-radius: 4px;
        background: #e9ecef;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .performance-fill {
        height: 100%;
        border-radius: 4px;
    }

    @media (max-width: 768px) {
        .dashboard-header {
            padding: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }
    }


    /* Component Visibility */
    .dashboard-component.hidden {
        display: none !important;
    }

    /* Search Highlight */
    .highlight {
        background-color: yellow;
        font-weight: bold;
    }

    /* Item Card Hover */
    .item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
</style>
<div class="no-print">
    <button type="button" class="btn btn-sm btn-light me-2" data-bs-toggle="modal" data-bs-target="#componentsModal">
        <i class="fas fa-cog me-1"></i>{{ __('general.customize_view') }}
    </button>
    <button onclick="window.print()" class="btn btn-sm btn-light me-2 no-print">
            <i class="fas fa-print me-1"></i>{{ __('general.print') }}
        </button>
    </div>
<div class="project-dashboard">
  
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h2 mb-2"><i class="fas fa-chart-line me-2"></i>{{ __('general.project_dashboard') }}</h1>
                    <p class="mb-0 opacity-75">{{ $project->name }}@if($project->client) - {{ $project->client->name }}@endif</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="status-badge bg-{{ $projectStatus['color'] }}">
                        <i class="fas fa-{{ $projectStatus['icon'] }} me-1"></i>
                        {{ $projectStatus['message'] }}
                    </span>
                    <div class="mt-2 text-white-50">
                        <small><i class="fas fa-sync-alt me-1"></i>{{ __('general.last_updated') }}:
                            {{ now()->format('d/m/Y H:i') }}</small>
                    </div>

                </div>
            </div>
        </div>

        <!-- Actions Section -->
        <div class="container-fluid pt-4 dashboard-component" data-component="actions">
            <div class="actions-section">
                <h4 class="gradient-text fw-bold mb-3">
                    <i class="fas fa-cogs me-2"></i>{{ __('general.actions') }}
                </h4>
                <div class="d-flex flex-wrap">

                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning action-btn">
                        <i class="fas fa-edit me-1"></i>{{ __('general.edit_project') }}
                    </a>

                    @can('projects-delete')
                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger action-btn" onclick="return confirm('{{ __('general.confirm_delete_project') }}')">
                            <i class="fas fa-trash me-1"></i>{{ __('general.delete_project') }}
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="container-fluid py-4">
            <div class="row g-4 mb-5 dashboard-component" data-component="statistics-cards">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="fw-bold mb-0">{{ $totalItems }}</h3>
                                <p class="text-muted mb-0">{{ __('general.work_items') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: {{ min($overallProgress, 100) }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="fw-bold mb-0">{{ number_format($overallProgress, 1) }}%</h3>
                                <p class="text-muted mb-0">{{ __('general.overall_progress') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $overallProgress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="fw-bold mb-0">{{ abs($daysPassed) }}</h3>
                                <p class="text-muted mb-0">{{ __('general.days_passed') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                @php
                                $totalDays = $daysPassed + $daysRemaining;
                                $passedPercentage = $totalDays > 0 ? ($daysPassed / $totalDays) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-warning" style="width: {{ $passedPercentage }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="fw-bold mb-0">{{ $totalEmployees }}</h3>
                                <p class="text-muted mb-0">{{ __('general.total_employees') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Client and Employees Information -->
            <div class="row g-4 mb-5 dashboard-component" data-component="client-employees-info">
                <!-- Client Information -->
                <div class="col-lg-6">
                    <div class="client-info-card dashboard-component" data-component="client-info">
                        <h4 class="gradient-text fw-bold mb-4">
                            <i class="fas fa-building me-2"></i>{{ __('general.client_information') }}
                        </h4>

                        @if($project->client)
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="client-avatar mx-auto mb-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($project->client->name) }}&background=4f46e5&color=fff&size=80"
                                        alt="{{ $project->client->name }}" class="rounded-circle" width="80"
                                        height="80">
                                </div>
                                <h5 class="fw-bold">{{ $project->client->name }}</h5>
                            </div>
                            <div class="col-md-8">
                                <div class="client-details">
                                    <div class="mb-2">
                                        <small class="text-muted">{{ __('general.contact_person') }}:</small>
                                        <div class="fw-medium">
                                            {{ $project->client->contact_person ?? __('general.not_specified') }}
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">{{ __('general.email') }}:</small>
                                        <div class="fw-medium">
                                            {{ $project->client->email ?? __('general.not_specified') }}
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">{{ __('general.phone') }}:</small>
                                        <div class="fw-medium">
                                            {{ $project->client->phone ?? __('general.not_specified') }}
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">{{ __('general.address') }}:</small>
                                        <div class="fw-medium">
                                            {{ $project->client->address ?? __('general.not_specified') }}
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">{{ __('general.projects_count') }}:</small>
                                        <div class="fw-medium">
                                            {{ $project->client->projects_count ?? $project->client->projects()->count() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-building fa-2x text-muted mb-2"></i>
                            <p class="text-muted">{{ __('general.no_client_assigned') }}</p>
                        </div>
                        @endif

                        {{-- <div class="mt-3 pt-3 border-top">
                            <a href="{{ route('clients.show', $project->client->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i>{{ __('general.view_client_details') }}
                        </a>
                    </div> --}}
                </div>
            </div>

            <!-- Employees Information -->
            <div class="col-lg-6">
                <div class="employees-info-card dashboard-component" data-component="employees-info">
                    <h4 class="gradient-text fw-bold mb-4">
                        <i class="fas fa-users me-2"></i>{{ __('general.team_members') }}
                    </h4>

                    <div class="employee-performance-list">
                        @forelse($project->employees as $employee)
                        @php
                        // حساب أداء الموظف (يمكن تعديل هذا الجزء بناءً على منطق التطبيق)
                        $employeeProgress = $employee
                        ->dailyProgress()
                        ->whereHas('projectItem', function ($query) use ($project) {
                        $query->where('project_id', $project->id);
                        })
                        ->sum('quantity');

                        $performancePercentage =
                        $employeeProgress > 0 ? min(100, ($employeeProgress / 1000) * 100) : 0; // 1000 كقيمة افتراضية للحد الأقصى
                        @endphp
                        <div class="employee-performance">
                            <div class="flex-shrink-0 me-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=4f46e5&color=fff"
                                    alt="{{ $employee->name }}" class="employee-avatar">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">{{ $employee->name }}</span>
                                    <span class="badge bg-primary">{{ $employeeProgress }}
                                        {{ __('general.units') }}</span>
                                </div>
                                <div class="performance-bar">
                                    <div class="performance-fill bg-success"
                                        style="width: {{ $performancePercentage }}%"></div>
                                </div>
                                <small
                                    class="text-muted">{{ $employee->position ?? __('general.employee') }}</small>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-3">
                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                            <p class="text-muted">{{ __('general.no_employees_assigned') }}</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        @can('employees-list')
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>{{ __('general.manage_employees') }}
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4 mb-5 dashboard-component" data-component="charts">
            <div class="col-lg-8">
                <div class="stat-card dashboard-component" data-component="bar-chart">
                    <h4 class="gradient-text fw-bold mb-4">
                        <i class="fas fa-chart-bar me-2"></i>{{ __('general.project_progress_overview') }}
                    </h4>
                    <div class="chart-container">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="stat-card dashboard-component" data-component="donut-chart">
                    <h4 class="gradient-text fw-bold mb-4">
                        <i class="fas fa-chart-pie me-2"></i>{{ __('general.progress_distribution') }}
                    </h4>
                    <div class="chart-container">
                        <canvas id="donutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hierarchical View: Subprojects → Categories → Items -->
        <div class="row g-4 mb-5 dashboard-component" data-component="hierarchical-view">
            <div class="col-12">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="gradient-text fw-bold mb-0">
                            <i class="fas fa-sitemap me-2"></i>{{ __('general.hierarchical_view') }}
                        </h4>
                        <div>
                            <input type="text" id="searchItems" class="form-control form-control-sm d-inline-block" style="width: 200px;" placeholder="{{ __('general.search') }}...">
                            <span class="badge bg-primary ms-2">{{ $totalItems }} {{ __('general.items') }}</span>
                        </div>
                    </div>

                    <div class="accordion accordion-flush" id="hierarchicalAccordion">
                        @if(isset($hierarchicalData) && count($hierarchicalData) > 0)
                        @foreach($hierarchicalData as $subprojectName => $subprojectData)
                        @php
                        $subprojectId = 'subproject-' . str_replace(' ', '-', $subprojectName);
                        $subproject = $subprojectData['subproject'];
                        @endphp
                        <div class="accordion-item mb-2 border rounded">
                            <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}" aria-expanded="false">
                                    <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                        <div>
                                            <i class="fas fa-folder-open me-2"></i>
                                            <strong>{{ $subprojectName }}</strong>
                                            @if($subproject && $subproject->weight)
                                            <span class="badge bg-info ms-2">{{ $subproject->weight }}%</span>
                                            @endif
                                        </div>
                                        <div class="text-end">
                                            <div class="small text-muted mb-1">
                                                {{ number_format($subprojectData['progress'], 1) }}% {{ __('general.completed') }}
                                            </div>
                                            <div class="progress" style="height: 6px; width: 150px;">
                                                <div class="progress-bar 
                                                                    @if($subprojectData['progress'] >= 80) bg-success
                                                                    @elseif($subprojectData['progress'] >= 50) bg-primary
                                                                    @elseif($subprojectData['progress'] >= 30) bg-warning
                                                                    @else bg-danger @endif"
                                                    style="width: {{ $subprojectData['progress'] }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#hierarchicalAccordion">
                                <div class="accordion-body">
                                    @foreach($subprojectData['categories'] as $categoryName => $categoryData)
                                    <div class="card mb-3">
                                        <div class="card-header bg-light">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fas fa-tag me-2"></i>
                                                    <strong>{{ $categoryName }}</strong>
                                                    <span class="badge bg-secondary ms-2">{{ $categoryData['count'] }} {{ __('general.items') }}</span>
                                                </div>
                                                <div class="text-end">
                                                    <small class="text-muted">{{ number_format($categoryData['progress'], 1) }}%</small>
                                                    <div class="progress" style="height: 4px; width: 100px; margin-top: 2px;">
                                                        <div class="progress-bar bg-info" style="width: {{ $categoryData['progress'] }}%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach($categoryData['items'] as $item)
                                                @php
                                                $completionPercentage = $item->total_quantity > 0
                                                ? ($item->completed_quantity / $item->total_quantity) * 100
                                                : 0;
                                                @endphp
                                                <div class="col-md-6 mb-3 item-card" data-item-name="{{ strtolower($item->workItem->name ?? '') }}">
                                                    <div class="border rounded p-3">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <div class="flex-grow-1">
                                                                <div class="fw-bold text-dark">{{ $item->workItem->name ?? '-' }}</div>
                                                                @if($item->workItem->unit ?? null)
                                                                <small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>{{ $item->workItem->unit }}</small>
                                                                @endif
                                                                @if($item->notes ?? null)
                                                                <small class="text-muted d-block"><i class="fas fa-sticky-note me-1"></i>{{ Str::limit($item->notes, 30) }}</small>
                                                                @endif
                                                            </div>
                                                            <span class="fw-bold text-primary ms-2">{{ number_format($completionPercentage, 1) }}%</span>
                                                        </div>
                                                        <div class="progress mb-2" style="height: 10px; border-radius: 5px;">
                                                            <div class="progress-bar
                                                                                        @if ($completionPercentage >= 80) bg-success
                                                                                        @elseif($completionPercentage >= 50) bg-primary
                                                                                        @elseif($completionPercentage >= 30) bg-warning
                                                                                        @else bg-danger @endif"
                                                                role="progressbar" style="width: {{ $completionPercentage }}%">
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-between text-muted small">
                                                            <span><i class="fas fa-check-circle text-success me-1"></i>{{ number_format($item->completed_quantity, 2) }}</span>
                                                            <span><i class="fas fa-clock text-warning me-1"></i>{{ number_format($item->remaining_quantity, 2) }}</span>
                                                            <span><i class="fas fa-list text-info me-1"></i>{{ number_format($item->total_quantity, 2) }}</span>
                                                        </div>
                                                        @if($item->start_date && $item->end_date)
                                                        <div class="mt-2 pt-2 border-top">
                                                            <small class="text-muted">
                                                                <i class="fas fa-calendar me-1"></i>
                                                                {{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }} -
                                                                {{ \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') }}
                                                            </small>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('general.no_items_found') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Items Progress (Legacy View) -->
        <div class="row g-4 mb-5 dashboard-component" data-component="work-items-progress">
            <div class="col-12">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="gradient-text fw-bold mb-0">
                            <i class="fas fa-list-check me-2"></i>{{ __('general.work_items_progress') }}
                        </h4>
                        <span class="badge bg-primary">{{ $totalItems }} {{ __('general.items') }}</span>
                    </div>

                    <div class="row">
                        @foreach ($project->items as $item)
                        @php
                        $completionPercentage =
                        $item->total_quantity > 0
                        ? ($item->completed_quantity / $item->total_quantity) * 100
                        : 0;
                        @endphp
                        <div class="col-md-6 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $item->workItem->name }}</div>
                                    @if($item->workItem->category ?? null)
                                    <small class="text-muted d-block"><i class="fas fa-folder me-1"></i>{{ $item->workItem->category->name }}</small>
                                    @endif
                                    @if($item->workItem->unit ?? null)
                                    <small class="text-muted d-block"><i class="fas fa-ruler me-1"></i>{{ $item->workItem->unit }}</small>
                                    @endif
                                    @if($item->notes ?? null)
                                    <small class="text-muted d-block"><i class="fas fa-sticky-note me-1"></i>{{ Str::limit($item->notes, 30) }}</small>
                                    @endif
                                </div>
                                <span
                                    class="fw-bold text-primary">{{ number_format($completionPercentage, 1) }}%</span>
                            </div>
                            <div class="progress" style="height: 12px; border-radius: 10px;">
                                <div class="progress-bar
                                        @if ($completionPercentage >= 80) bg-success
                                        @elseif($completionPercentage >= 50) bg-primary
                                        @elseif($completionPercentage >= 30) bg-warning
                                        @else bg-danger @endif"
                                    role="progressbar" style="width: {{ $completionPercentage }}%">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 text-muted small">
                                <span>{{ number_format($item->completed_quantity) }}
                                    {{ $item->workItem->unit }}</span>
                                <span>{{ number_format($item->remaining_quantity) }}
                                    {{ $item->workItem->unit }}</span>
                                <span>{{ number_format($item->total_quantity) }}
                                    {{ $item->workItem->unit }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Timeline -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="stat-card dashboard-component" data-component="recent-activity">
                    <h4 class="gradient-text fw-bold mb-4">
                        <i class="fas fa-history me-2"></i>{{ __('general.daily_progress_record') }}
                    </h4>

                    <div class="timeline">
                        @foreach ($recentProgress as $date => $progresses)
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span
                                    class="fw-bold text-dark">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</span>
                                <span class="badge bg-light text-dark">
                                    {{ $progresses->sum('quantity') }} {{ __('general.units') }}
                                </span>
                            </div>
                            @foreach ($progresses as $progress)
                            <div class="d-flex align-items-center mb-2 p-2 bg-light rounded">
                                <div class="flex-shrink-0">
                                    @if($progress->employee ?? null)
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($progress->employee->name) }}&background=4f46e5&color=fff"
                                        alt="{{ $progress->employee->name }}" class="employee-avatar">
                                    @else
                                    <img src="https://ui-avatars.com/api/?name=Unknown&background=6c757d&color=fff"
                                        alt="Unknown" class="employee-avatar">
                                    @endif
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="fw-medium">{{ $progress->employee->name ?? 'موظف غير معروف' }}</div>
                                    <div class="fw-semibold text-dark">{{ $progress->projectItem->workItem->name ?? '-' }}</div>
                                    @if($progress->projectItem->workItem->category ?? null)
                                    <small class="text-muted d-block"><i class="fas fa-folder me-1"></i>{{ $progress->projectItem->workItem->category->name }}</small>
                                    @endif
                                    @if($progress->projectItem->notes ?? null)
                                    <small class="text-muted d-block"><i class="fas fa-sticky-note me-1"></i>{{ Str::limit($progress->projectItem->notes, 25) }}</small>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-primary">{{ $progress->quantity }}</div>
                                    <small
                                        class="text-muted">{{ $progress->projectItem->workItem->unit ?? '' }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="stat-card dashboard-component" data-component="timeline">
                    <h4 class="gradient-text fw-bold mb-4">
                        <i class="fas fa-project-diagram me-2"></i>{{ __('general.project_timeline') }}
                    </h4>

                    <div class="timeline">
                        @if($project->start_date)
                        <div class="timeline-item">
                            <div class="fw-bold text-primary">{{ __('general.start_date') }}</div>
                            <div class="text-muted">
                                {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                            </div>
                            <small class="text-success">{{ __('general.project_kickoff') }}</small>
                        </div>
                        @endif

                        <div class="timeline-item">
                            <div class="fw-bold text-primary">{{ __('general.current_date') }}</div>
                            <div class="text-muted">{{ now()->format('d/m/Y') }}</div>
                            <small class="text-info">{{ __('general.progress') }}:
                                {{ number_format($overallProgress, 1) }}%</small>
                        </div>

                        @if ($project->end_date)
                        <div class="timeline-item">
                            <div class="fw-bold text-primary">{{ __('general.end_date') }}</div>
                            <div class="text-muted">
                                {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }}
                            </div>
                            <small class="text-warning">{{ __('general.expected_completion') }}</small>
                        </div>
                        @endif
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-3">{{ __('general.project_information') }}</h6>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <small class="text-muted">{{ __('general.client') }}:</small>
                                <div class="fw-medium">{{ $project->client->name ?? __('general.not_specified') }}</div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">{{ __('general.working_zone') }}:</small>
                                <div class="fw-medium">{{ $project->working_zone }}</div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">{{ __('general.status') }}:</small>
                                <div class="fw-medium text-capitalize">{{ $project->status }}</div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">{{ __('general.project_duration') }}:</small>
                                <div class="fw-medium">{{ $daysPassed + $daysRemaining }}
                                    {{ __('general.days') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Components Visibility Modal -->
<div class="modal fade" id="componentsModal" tabindex="-1" aria-labelledby="componentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="componentsModalLabel">
                    <i class="fas fa-cog me-2"></i>{{ __('general.customize_view') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="statistics-cards" id="check-statistics" checked>
                            <label class="form-check-label" for="check-statistics">
                                <i class="fas fa-chart-line me-2"></i>{{ __('general.statistics_cards') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="client-info" id="check-client" checked>
                            <label class="form-check-label" for="check-client">
                                <i class="fas fa-building me-2"></i>{{ __('general.client_information') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="employees-info" id="check-employees" checked>
                            <label class="form-check-label" for="check-employees">
                                <i class="fas fa-users me-2"></i>{{ __('general.team_members') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="bar-chart" id="check-bar-chart" checked>
                            <label class="form-check-label" for="check-bar-chart">
                                <i class="fas fa-chart-bar me-2"></i>{{ __('general.progress_chart') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="donut-chart" id="check-donut-chart" checked>
                            <label class="form-check-label" for="check-donut-chart">
                                <i class="fas fa-chart-pie me-2"></i>{{ __('general.progress_distribution') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="hierarchical-view" id="check-hierarchical" checked>
                            <label class="form-check-label" for="check-hierarchical">
                                <i class="fas fa-sitemap me-2"></i>{{ __('general.hierarchical_view') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="work-items-progress" id="check-work-items" checked>
                            <label class="form-check-label" for="check-work-items">
                                <i class="fas fa-list-check me-2"></i>{{ __('general.work_items_progress') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="recent-activity" id="check-activity" checked>
                            <label class="form-check-label" for="check-activity">
                                <i class="fas fa-history me-2"></i>{{ __('general.daily_progress_record') }}
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input component-checkbox" type="checkbox" value="timeline" id="check-timeline" checked>
                            <label class="form-check-label" for="check-timeline">
                                <i class="fas fa-project-diagram me-2"></i>{{ __('general.project_timeline') }}
                            </label>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllComponents">
                        <i class="fas fa-check-double me-1"></i>{{ __('general.select_all') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllComponents">
                        <i class="fas fa-times me-1"></i>{{ __('general.deselect_all') }}
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('general.close') }}</button>
                <button type="button" class="btn btn-primary" id="saveComponentsSettings">
                    <i class="fas fa-save me-1"></i>{{ __('general.save') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // بيانات الرسوم البيانية
        const workItems = @json($chartData['work_items']);
        const completionPercentages = @json($chartData['completion_percentages']);
        const weeklyProgress = @json($chartData['weekly_progress']);

        // مخطط التقدم (Bar Chart)
        const progressCtx = document.getElementById('progressChart').getContext('2d');
        const progressChart = new Chart(progressCtx, {
            type: 'bar',
            data: {
                labels: workItems,
                datasets: [{
                    label: '{{ __('general.progress_percentage') }}',
                    data: completionPercentages,
                    backgroundColor: 'rgba(79, 70, 229, 0.7)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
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

        // مخطط الدونات (Donut Chart)
        const donutCtx = document.getElementById('donutChart').getContext('2d');
        const donutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['{{ __('general.completed') }}', '{{ __('general.remaining') }}'],
                datasets: [{
                    data: [{{ $overallProgress }}, {{ 100 - $overallProgress }}],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // تحديث تلقائي كل 30 ثانية
        setInterval(() => {
            // يمكن إضافة تحديث للبيانات هنا إذا كان مطلوباً
            console.log('Auto-refresh dashboard data');
        }, 30000);
    });

    // Component Visibility Management
    (function() {
        const STORAGE_KEY = 'dashboard_components_visibility';

        // Map component values to checkbox IDs
        const componentToCheckboxId = {
            'statistics-cards': 'check-statistics',
            'client-info': 'check-client',
            'employees-info': 'check-employees',
            'bar-chart': 'check-bar-chart',
            'donut-chart': 'check-donut-chart',
            'hierarchical-view': 'check-hierarchical',
            'work-items-progress': 'check-work-items',
            'recent-activity': 'check-activity',
            'timeline': 'check-timeline'
        };

        // Load saved visibility settings
        function loadVisibilitySettings() {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                try {
                    const settings = JSON.parse(saved);
                    Object.keys(settings).forEach(component => {
                        const checkboxId = componentToCheckboxId[component];
                        if (checkboxId) {
                            const checkbox = document.querySelector(`#${checkboxId}`);
                            if (checkbox) {
                                checkbox.checked = settings[component];
                            }
                        }

                        const element = document.querySelector(`[data-component="${component}"]`);
                        if (element) {
                            if (!settings[component]) {
                                element.classList.add('hidden');
                            } else {
                                element.classList.remove('hidden');
                            }
                        }
                    });
                } catch (e) {
                    console.error('Error loading visibility settings:', e);
                }
            }
        }

        // Save visibility settings
        function saveVisibilitySettings() {
            const checkboxes = document.querySelectorAll('.component-checkbox');
            const settings = {};

            checkboxes.forEach(checkbox => {
                const component = checkbox.value;
                settings[component] = checkbox.checked;

                const element = document.querySelector(`[data-component="${component}"]`);
                if (element) {
                    if (checkbox.checked) {
                        element.classList.remove('hidden');
                    } else {
                        element.classList.add('hidden');
                    }
                }
            });

            localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
        }

        // Initialize checkboxes
        function initializeCheckboxes() {
            const checkboxes = document.querySelectorAll('.component-checkbox');
            checkboxes.forEach(checkbox => {
                // Check if event listener already exists
                if (!checkbox.hasAttribute('data-listener-attached')) {
                    checkbox.setAttribute('data-listener-attached', 'true');
                    checkbox.addEventListener('change', function() {
                        const component = this.value;
                        const element = document.querySelector(`[data-component="${component}"]`);

                        if (element) {
                            if (this.checked) {
                                element.classList.remove('hidden');
                            } else {
                                element.classList.add('hidden');
                            }
                        }
                    });
                }
            });
        }


        // Search functionality
        const searchInput = document.getElementById('searchItems');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const itemCards = document.querySelectorAll('.item-card');

                itemCards.forEach(card => {
                    const itemName = card.getAttribute('data-item-name') || '';
                    if (itemName.includes(searchTerm) || searchTerm === '') {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }

        // Initialize everything when DOM is ready
        function initializeDashboard() {
            // Load saved settings first
            loadVisibilitySettings();
            // Then initialize checkboxes
            initializeCheckboxes();

            // Initialize buttons
            const saveButton = document.getElementById('saveComponentsSettings');
            if (saveButton && !saveButton.hasAttribute('data-listener-attached')) {
                saveButton.setAttribute('data-listener-attached', 'true');
                saveButton.addEventListener('click', function() {
                    saveVisibilitySettings();
                    const modalElement = document.getElementById('componentsModal');
                    if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) {
                            modal.hide();
                        } else {
                            // Fallback if Bootstrap modal is not initialized
                            const bsModal = new bootstrap.Modal(modalElement);
                            bsModal.hide();
                        }
                    }
                });
            }

            // Select all button
            const selectAllBtn = document.getElementById('selectAllComponents');
            if (selectAllBtn && !selectAllBtn.hasAttribute('data-listener-attached')) {
                selectAllBtn.setAttribute('data-listener-attached', 'true');
                selectAllBtn.addEventListener('click', function() {
                    document.querySelectorAll('.component-checkbox').forEach(cb => {
                        cb.checked = true;
                        const component = cb.value;
                        const element = document.querySelector(`[data-component="${component}"]`);
                        if (element) {
                            element.classList.remove('hidden');
                        }
                    });
                });
            }

            // Deselect all button
            const deselectAllBtn = document.getElementById('deselectAllComponents');
            if (deselectAllBtn && !deselectAllBtn.hasAttribute('data-listener-attached')) {
                deselectAllBtn.setAttribute('data-listener-attached', 'true');
                deselectAllBtn.addEventListener('click', function() {
                    document.querySelectorAll('.component-checkbox').forEach(cb => {
                        cb.checked = false;
                        const component = cb.value;
                        const element = document.querySelector(`[data-component="${component}"]`);
                        if (element) {
                            element.classList.add('hidden');
                        }
                    });
                });
            }
        }

        // Wait for DOM to be fully loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeDashboard);
        } else {
            // DOM already loaded, initialize immediately
            setTimeout(initializeDashboard, 100);
        }
    })();
</script>
@endsection