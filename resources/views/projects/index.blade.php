@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>
@endsection
@section('title', __('projects.list'))

@section('content')
    <div class="m-2 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0">{{ __('projects.list') }}</h5>

            <!-- زر عرض المسودات -->
            @can('projects-list')
                <a href="{{ route('projects.drafts') }}" class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-file-alt me-1"></i>
                    {{ __('general.drafts') }}
                    @if (isset($draftsCount) && $draftsCount > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $draftsCount }}</span>
                    @endif
                </a>
            @endcan
        </div>
        @can('projects-create')
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('projects.new') }}
            </a>
        @endcan
    </div>

    <div class="card border-0 rounded-0">
        <div class="card-header border-0">
            <div class="table-responsive" style="overflow-x: auto;">
                <table id="myTable" class="table table-striped mb-0 w-100" style="min-width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('projects.name') }}</th>
                            <th>{{ __('projects.client') }}</th>
                            <th>{{ __('general.status') }}</th>
                            <th>{{ __('general.type_of_project') }}</th>
                            <th>{{ __('projects.start_date') }}</th>
                            <th>{{ __('projects.end_date') }}</th>
                            @canany(['projects-view', 'projects-edit', 'projects-progress', 'projects-delete'])
                                <th>{{ __('projects.actions') }}</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->client->name }}</td>
                                <td>
                                    @switch($project->status)
                                        @case('active')
                                            <span class="badge bg-success">{{ __('general.active') }}</span>
                                        @break

                                        @case('completed')
                                            <span class="badge bg-secondary">{{ __('general.completed') }}</span>
                                        @break

                                        @case('pending')
                                            <span class="badge bg-warning">{{ __('general.pending') }}</span>
                                        @break
                                    @endswitch
                                </td>
                                <td>
                                    {{ $project->type ? $project->type->name : __('general.not_specified') }}
                                </td>
                                <td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') : '' }}
                                </td>
                                <td>
                                    {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d-m-Y') : __('general.in_progress') }}
                                </td>

                                @canany(abilities: ['projects-view', 'projects-edit', 'projects-progress',
                                    'projects-delete'])
                                    <td>
                                        @can('projects-view')
                                            <a href="{{ route('projects.dashboard', $project->id) }}"
                                                class="btn btn-icon-square-sm btn-primary" style='font-size:10px;'
                                                title="{{ __('general.view') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan
                                        @can('projects-edit')
                                            <a href="{{ route('projects.edit', $project) }}"
                                                class="btn btn-icon-square-sm btn-success" style='font-size:10px;'
                                                title="{{ __('general.edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('projects-progress')
                                            <a href="{{ route('projects.progress', $project) }}"
                                                class="btn btn-icon-square-sm btn-info" style='font-size:10px;'
                                                title="{{ __('general.progress_report') }}">
                                                <i class="fas fa-chart-bar"></i>
                                            </a>
                                        @endcan
                                        @can('projects-gantt')
                                            <a href="{{ route('projects.gantt', $project) }}"
                                                class="btn btn-sm btn-outline-primary" title="{{ __('general.gantt_chart') }}">
                                                <i class="fas fa-chart-gantt"></i>
                                            </a>
                                        @endcan
                                        @can('projects-delete')
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon-square-sm "
                                                    style='font-size:10px;'
                                                    onclick="return confirm('{{ __('projects.confirm_delete') }}')"
                                                    title="{{ __('general.delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
