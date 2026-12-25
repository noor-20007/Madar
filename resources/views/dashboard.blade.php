@extends('layouts.app')

@section('title', __('general.dashboard'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ @filemtime(public_path('css/dashboard.css')) }}">
@endpush

@section('content')
    <div class="dashboard-shell" id="dashboardShell">
        @can('dashboard-view')
            <div class="dash-topbar">
                <div class="dash-topbar__inner">
                    <div>
                        <div class="dash-eyebrow">{{ __('general.system_name') }}</div>
                        <h1 class="dash-title">{{ __('general.dashboard') }}</h1>
                        <p class="dash-subtitle">{{ __('general.dashboard_subtitle') }}</p>
                    </div>
                    <div class="dash-topbar__meta">
                        <div class="dash-date">
                            <span class="dash-date__label">{{ __('general.date') }}</span>
                            <span class="dash-date__value" id="current-date">{{ now()->format('Y-m-d') }}</span>
                        </div>
                        <button type="button" class="dash-btn dash-btn--ghost" onclick="window.print()">
                            <i class="fas fa-print"></i>
                            <span>{{ __('general.print') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="dash-container">
                {{-- KPI STRIP --}}
                <div class="kpi-grid">
                    <div class="kpi-card kpi-card--primary">
                        <div class="kpi-card__head">
                            <span class="kpi-card__label">{{ __('general.total_projects') }}</span>
                            <span class="kpi-card__icon"><i class="fas fa-layer-group"></i></span>
                        </div>
                        <div class="kpi-card__value" id="projectsCount">{{ $projectsCount }}</div>
                        <div class="kpi-card__foot">
                            <span class="kpi-pill">{{ $activeProjectsCount }} {{ __('general.active') }}</span>
                            <a class="kpi-link" href="{{ route('projects.index') }}">{{ __('general.view_all') }}</a>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card__head">
                            <span class="kpi-card__label">{{ __('general.completed_projects') }}</span>
                            <span class="kpi-card__icon kpi-card__icon--success"><i class="fas fa-check-circle"></i></span>
                        </div>
                        <div class="kpi-card__value" id="completedProjectsCount">{{ $completedProjectsCount }}</div>
                        <div class="kpi-card__foot">
                            <span class="kpi-muted">{{ $pendingProjectsCount }} {{ __('general.pending') }}</span>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-card__head">
                            <span class="kpi-card__label">{{ __('general.overall_progress') }}</span>
                            <span class="kpi-card__icon kpi-card__icon--ink"><i class="fas fa-chart-line"></i></span>
                        </div>
                        <div class="kpi-card__value"><span id="overallProgressValue">{{ $progress }}</span><span class="kpi-unit">%</span></div>
                        <div class="kpi-card__foot">
                            <div class="kpi-progress">
                                <div class="kpi-progress__bar" id="overallProgressBar" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="kpi-card {{ $overdueProjectsCount > 0 ? 'kpi-card--danger' : '' }}">
                        <div class="kpi-card__head">
                            <span class="kpi-card__label">{{ __('general.remaining') }}</span>
                            <span class="kpi-card__icon kpi-card__icon--danger"><i class="fas fa-triangle-exclamation"></i></span>
                        </div>
                        <div class="kpi-card__value" id="overdueProjectsCount">{{ $overdueProjectsCount }}</div>
                        <div class="kpi-card__foot">
                            <span class="kpi-muted">{{ __('general.total_employees') }}: <strong id="teamMembersCount">{{ $teamMembersCount }}</strong></span>
                        </div>
                    </div>
                </div>

                {{-- FILTERS + STATUS --}}
                <div class="panel-grid panel-grid--top">
                    <div class="panel panel--filters">
                        <div class="panel__header">
                            <div>
                                <h2 class="panel__title">{{ __('general.filter') }}</h2>
                                <p class="panel__hint">{{ __('general.dashboard_subtitle') }}</p>
                            </div>
                            <div class="panel__actions">
                                <a href="{{ route('dashboard') }}" class="dash-btn dash-btn--ghost dash-btn--sm">
                                    <i class="fas fa-rotate-left"></i>
                                    <span>{{ __('general.reset') }}</span>
                                </a>
                            </div>
                        </div>
                        <div class="panel__body">
                            <form action="{{ route('dashboard') }}" method="GET" id="filterForm" class="filter-form">
                                <div class="filter-field">
                                    <label for="status" class="filter-label">{{ __('general.status') }}</label>
                                    <select name="status" id="status" class="filter-control">
                                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>{{ __('general.all') }}</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('general.active') }}</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('general.completed') }}</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('general.pending') }}</option>
                                    </select>
                                </div>

                                <div class="filter-field">
                                    <label for="project_id" class="filter-label">{{ __('general.project') }}</label>
                                    <select name="project_id" id="project_id" class="filter-control">
                                        <option value="">{{ __('general.select_project') }}</option>
                                        @foreach ($allProjects as $proj)
                                            <option value="{{ $proj->id }}" {{ request('project_id') == $proj->id ? 'selected' : '' }}>{{ $proj->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filter-field">
                                    <label for="employee_id" class="filter-label">{{ __('general.employee') }}</label>
                                    <select name="employee_id" id="employee_id" class="filter-control">
                                        <option value="">{{ __('general.select_employee') }}</option>
                                        @foreach ($teamMembers as $member)
                                            <option value="{{ $member->id }}" {{ request('employee_id') == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filter-field">
                                    <label for="type_id" class="filter-label">{{ __('general.project__type') }}</label>
                                    <select name="type_id" id="type_id" class="filter-control">
                                        <option value="">{{ __('general.select_type') }}</option>
                                        @foreach ($projectTypes as $type)
                                            <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filter-field">
                                    <label for="item_id" class="filter-label">{{ __('general.item') }}</label>
                                    <select name="item_id" id="item_id" class="filter-control">
                                        <option value="">{{ __('general.select_item') }}</option>
                                        @foreach ($allItems as $item)
                                            <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filter-field">
                                    <label for="date_range" class="filter-label">{{ __('general.date_range') }}</label>
                                    <input type="number" min="1" max="365" name="date_range" id="date_range" class="filter-control"
                                        placeholder="{{ __('general.last_x_days') }}" value="{{ request('date_range') }}">
                                    <div class="filter-error" id="dateRangeError"></div>
                                </div>

                                <div class="filter-actions">
                                    <button type="submit" class="dash-btn dash-btn--primary" id="applyFilters">
                                        <i class="fas fa-filter"></i>
                                        <span>{{ __('general.apply_filters') }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="panel panel--status">
                        <div class="panel__header">
                            <div>
                                <h2 class="panel__title">{{ __('general.project_status_distribution') }}</h2>
                                <p class="panel__hint">{{ __('general.project_status_overview') }}</p>
                            </div>
                        </div>
                        <div class="panel__body panel__body--chart">
                            <div class="status-layout">
                                <div class="status-chart-wrap">
                                    <canvas id="projectStatusChart"></canvas>
                                </div>
                                <div class="status-legend">
                                    <div class="status-legend__row">
                                        <span class="status-dot status-dot--active"></span>
                                        <span class="status-legend__name">{{ __('general.active') }}</span>
                                        <span class="status-legend__value" id="legendActive">{{ $activeProjectsCount }}</span>
                                    </div>
                                    <div class="status-legend__row">
                                        <span class="status-dot status-dot--completed"></span>
                                        <span class="status-legend__name">{{ __('general.completed') }}</span>
                                        <span class="status-legend__value" id="legendCompleted">{{ $completedProjectsCount }}</span>
                                    </div>
                                    <div class="status-legend__row">
                                        <span class="status-dot status-dot--pending"></span>
                                        <span class="status-legend__name">{{ __('general.pending') }}</span>
                                        <span class="status-legend__value" id="legendPending">{{ $pendingProjectsCount }}</span>
                                    </div>
                                    <div class="status-legend__divider"></div>
                                    <div class="status-legend__row status-legend__row--muted">
                                        <span class="status-legend__name">{{ __('general.completion_percentage') }}</span>
                                        <span class="status-legend__value" id="legendCompletion">{{ $projectsCount > 0 ? round(($completedProjectsCount / $projectsCount) * 100) : 0 }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CHARTS --}}
                <div class="panel-grid panel-grid--charts">
                    <div class="panel">
                        <div class="panel__header">
                            <div>
                                <h2 class="panel__title">{{ __('general.project_progress') }}</h2>
                                <p class="panel__hint">{{ __('general.project_completion_status') }}</p>
                            </div>
                        </div>
                        <div class="panel__body panel__body--chart panel__body--chart-lg">
                            <canvas id="projectProgressChart"></canvas>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel__header">
                            <div>
                                <h2 class="panel__title">{{ __('general.planned_vs_actual_progress') }}</h2>
                                <p class="panel__hint">{{ __('general.planned_vs_actual_comparison') }}</p>
                            </div>
                        </div>
                        <div class="panel__body panel__body--chart panel__body--chart-lg">
                            <canvas id="plannedVsActualChart"></canvas>
                        </div>
                    </div>
                </div>

                {{-- PROJECTS TABLE --}}
                <div class="panel panel--table">
                    <div class="panel__header">
                        <div>
                            <h2 class="panel__title">{{ __('general.projects_overview') }}</h2>
                            <p class="panel__hint"><span id="projectsTableCount">{{ $projects->count() }}</span> {{ __('general.projects') }}</p>
                        </div>
                    </div>
                    <div class="panel__body panel__body--flush">
                        <div class="table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('general.project_name') }}</th>
                                        <th>{{ __('general.start_date') }}</th>
                                        <th>{{ __('general.deadline') }}</th>
                                        <th class="th-progress">{{ __('general.progress') }}</th>
                                        <th>{{ __('general.status') }}</th>
                                        <th class="th-action">{{ __('general.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="projectsTableBody">
                                    @forelse ($projects as $project)
                                        <tr>
                                            <td class="td-name">
                                                <a href="{{ route('projects.show', $project->id) }}" class="project-link">{{ $project->name }}</a>
                                            </td>
                                            <td class="td-date">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '—' }}</td>
                                            <td class="td-date">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '—' }}</td>
                                            <td>
                                                <div class="progress-cell">
                                                    <div class="progress-track">
                                                        <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                                                    </div>
                                                    <span class="progress-num">{{ $project->progress }}%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-pill status-pill--{{ $project->status }}">
                                                    {{ __('general.' . $project->status) }}
                                                </span>
                                            </td>
                                            <td class="td-action">
                                                <a class="table-action" href="{{ route('projects.show', $project->id) }}" title="{{ __('general.view') }}">
                                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty-row">
                                                <div class="empty-state">
                                                    <i class="fas fa-folder-open"></i>
                                                    <span>{{ __('general.no_projects_found') }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="dash-container">
                <div class="empty-state empty-state--page">
                    <i class="fas fa-lock"></i>
                    <span>{{ __('general.not_authorized') ?? 'Not authorized' }}</span>
                </div>
            </div>
        @endcan
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        window.DASHBOARD_CONFIG = {
            endpoint: @json(route('dashboard')),
            locale: @json(app()->getLocale()),
            labels: {
                active: @json(__('general.active')),
                completed: @json(__('general.completed')),
                pending: @json(__('general.pending')),
                planned: @json(__('general.planned_progress')),
                actual: @json(__('general.actual_progress')),
                completion: @json(__('general.percentage_completed')),
                noProjects: @json(__('general.no_projects_found')),
                view: @json(__('general.view')),
                apply: @json(__('general.apply_filters')),
                filtering: @json(__('general.loading') ?? 'Loading...'),
                invalidDays: @json(__('general.invalid_days') ?? 'Enter a number between 1 and 365')
            },
            initial: {
                progress: @json($projectProgressData),
                status: @json($projectStatusData),
                plannedVsActual: @json($plannedVsActualData),
                counts: {
                    projects: @json($projectsCount),
                    active: @json($activeProjectsCount),
                    completed: @json($completedProjectsCount),
                    pending: @json($pendingProjectsCount),
                    overdue: @json($overdueProjectsCount),
                    team: @json($teamMembersCount),
                    overall: @json($progress)
                }
            }
        };
    </script>
    <script src="{{ asset('js/dashboard.js') }}?v={{ @filemtime(public_path('js/dashboard.js')) }}" defer></script>
@endsection
