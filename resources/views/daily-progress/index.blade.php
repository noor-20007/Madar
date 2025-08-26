@extends('layouts.app')

@section('title', __('general.daily_progress_title'))

@section('content')
    <style>
        /* Base */
        body { background-color: #f4f6fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-main { border: 0; box-shadow: 0 6px 18px rgba(14,30,60,0.06); }

        /* Header */
        .page-head { display: flex; gap: 16px; align-items: center; justify-content: space-between; }
        .page-head .title { font-size: 1.4rem; font-weight: 700; color: #0747a6; }

        /* Summary boxes */
        .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; }
        .summary .stat { padding: 12px; border-radius: 10px; background: linear-gradient(180deg, #fff, #fafcff); }
        .stat .num { font-weight: 700; font-size: 1.2rem; }
        .stat .label { color: #6b7280; font-size: 0.85rem; }

        /* Filters */
        .filter-card { padding: 10px 14px; border-radius: 10px; }
        .view-options .btn { min-width: 140px; }

        /* Table */
        .table thead th { position: sticky; top: 0; background: #0d6efd; color: #fff; z-index: 2; }
        .table tbody tr:hover { background: rgba(13,110,253,0.04); }
        .progress-container { display:flex; gap:10px; align-items:center; }
        .percentage-text { width:56px; text-align:left; font-weight:600; }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .page-head { flex-direction: column; align-items: flex-start; gap: 8px; }
            .view-options { flex-wrap: wrap; }
            .table-responsive { overflow-x:auto; }
        }
    </style>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card card-main mb-3">
                    <div class="card-body">
                        <div class="page-head">
                            <div>
                                <div class="title">{{ __('general.daily_progress_title') }}</div>
                                <div class="text-muted">{{ __('general.daily_progress_subtitle') }}</div>
                            </div>

                            <div class="d-flex gap-2 align-items-center">
                                <a href="{{ route('daily-progress.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus"></i> {{ __('general.add_new') }}
                                </a>
                                <a href="#" onclick="window.print();return false;" class="btn btn-outline-secondary">
                                    <i class="fas fa-print"></i> {{ __('general.print') }}
                                </a>
                            </div>
                        </div>

                        <div class="mt-3 summary">
                            <div class="stat">
                                <div class="num">{{ $dailyProgress->total() }}</div>
                                <div class="label">{{ __('general.total_records') }}</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ number_format($dailyProgress->sum('quantity')) }}</div>
                                <div class="label">{{ __('general.total_quantity') }}</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ $dailyProgress->count() }}</div>
                                <div class="label">{{ __('general.current_page') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- View Options -->
                <div class="d-flex justify-content-start mb-2 view-options">
                    <a href="{{ route('daily-progress.index', array_merge(request()->except('page'), ['view_all' => false])) }}"
                       class="btn {{ !request('view_all') ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="fas fa-calendar-day me-1"></i> {{ __('general.view_today') }}
                    </a>
                    <a href="{{ route('daily-progress.index', array_merge(request()->except('page'), ['view_all' => true])) }}"
                       class="btn {{ request('view_all') ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="fas fa-list me-1"></i> {{ __('general.view_all') }}
                    </a>
                </div>

                <!-- Filters Card -->
                <div class="card filter-card mb-3">
                    <div class="card-body">
                        <form method="GET" action="{{ route('daily-progress.index') }}" class="row g-2 align-items-end">
                            @if(request('view_all'))
                                <input type="hidden" name="view_all" value="true">
                            @endif

                            <div class="col-md-3 col-12">
                                <label for="progress_date" class="form-label">{{ __('general.filter_by_date') }}:</label>
                                <input type="date" class="form-control" id="progress_date" name="progress_date"
                                       value="{{ request('progress_date') }}">
                            </div>

                            <div class="col-md-3 col-12">
                                <label for="project_id" class="form-label">{{ __('general.project') }}:</label>
                                <select name="project_id" id="project_id" class="form-select">
                                    <option value="">{{ __('general.all_projects') }}</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> {{ __('general.apply_filter') }}
                                </button>
                                <a href="{{ route('daily-progress.index', request('view_all') ? ['view_all' => true] : []) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> {{ __('general.reset') }}
                                </a>
                            </div>

                            <div class="col-12 mt-2 text-muted small">
                                {{ __('general.filter_hint') }}
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table -->
                <div class="card card-main">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('general.date') }}</th>
                                        <th>{{ __('general.project') }}</th>
                                        <th>{{ __('general.item') }}</th>
                                        <th>{{ __('general.quantity') }}</th>
                                        <th>{{ __('general.percentage') }}</th>
                                        <th>{{ __('general.employee') }}</th>
                                        <th class="text-center">{{ __('general.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($dailyProgress as $progress)
                                        <tr>
                                            <td>{{ $progress->progress_date->format('Y-m-d') }}</td>
                                            <td>{{ $progress->project->name ?? __('general.not_specified') }}</td>
                                            <td>
                                                @if($progress->projectItem && $progress->projectItem->workItem)
                                                    {{ $progress->projectItem->workItem->name }}
                                                @else
                                                    {{ __('general.not_specified') }}
                                                @endif
                                            </td>
                                            <td>{{ number_format($progress->quantity) }}</td>
                                            <td>
                                                <div class="progress-container">
                                                    <span class="percentage-text">{{ $progress->completion_percentage }}%</span>
                                                    <div class="progress" style="height:16px; flex:1;">
                                                        <div class="progress-bar bg-success"
                                                             role="progressbar"
                                                             style="width: {{ $progress->completion_percentage }}%;"
                                                             aria-valuenow="{{ $progress->completion_percentage }}"
                                                             aria-valuemin="0"
                                                             aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $progress->employee->name ?? __('general.not_specified') }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('daily-progress.edit', $progress->id) }}" class="btn btn-sm btn-primary" title="{{ __('general.edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <form action="{{ route('daily-progress.destroy', $progress->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('general.confirm_delete') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ __('general.delete') }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">{{ __('general.no_records') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($dailyProgress->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $dailyProgress->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('progress_date');
            const urlParams = new URLSearchParams(window.location.search);
            const viewAll = urlParams.get('view_all');

            if (!dateInput?.value && !viewAll) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
            }
        });
    </script>

@endsection
