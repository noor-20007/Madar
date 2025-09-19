@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>

@endsection
@section('title', __('activity-logs.activity_logs'))

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('activity-logs.activity_logs') }}</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <form method="GET" action="{{ route('activity-logs.index') }}" class="form-inline">
                                    <div class="form-group mr-2">
                                        <label for="log_name" class="mr-2">{{ __('activity-logs.log_name') }}:</label>
                                        <select name="log_name" id="log_name" class="form-control form-control-sm">
                                            <option value="">{{ __('activity-logs.all_logs') }}</option>
                                            @foreach ($logNames as $logName)
                                                <option value="{{ $logName }}"
                                                    {{ request('log_name') == $logName ? 'selected' : '' }}>
                                                    {{ $logName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mr-2">
                                        <label for="event" class="mr-2">{{ __('activity-logs.event') }}:</label>
                                        <select name="event" id="event" class="form-control form-control-sm">
                                            <option value="">{{ __('activity-logs.all_events') }}</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event }}"
                                                    {{ request('event') == $event ? 'selected' : '' }}>
                                                    {{ ucfirst($event) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mr-2">
                                        <label for="subject_type" class="mr-2">{{ __('activity-logs.subject') }}
                                            {{ __('activity-logs.type') }}:</label>
                                        <select name="subject_type" id="subject_type" class="form-control form-control-sm">
                                            <option value="">{{ __('activity-logs.all_types') }}</option>
                                            @foreach ($subjectTypes as $subjectType)
                                                <option value="{{ $subjectType }}"
                                                    {{ request('subject_type') == $subjectType ? 'selected' : '' }}>
                                                    {{ class_basename($subjectType) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mr-2">
                                        <label for="date_from" class="mr-2">{{ __('activity-logs.from_date') }}:</label>
                                        <input type="date" name="date_from" id="date_from"
                                            class="form-control form-control-sm" value="{{ request('date_from') }}">
                                    </div>

                                    <div class="form-group mr-2">
                                        <label for="date_to" class="mr-2">{{ __('activity-logs.to_date') }}:</label>
                                        <input type="date" name="date_to" id="date_to"
                                            class="form-control form-control-sm" value="{{ request('date_from') }}">

                                        <div class="form-group mr-2">
                                            <button type="submit"
                                                class="btn btn-primary btn-sm">{{ __('activity-logs.filter') }}</button>
                                            <a href="{{ route('activity-logs.index') }}"
                                                class="btn btn-secondary btn-sm">{{ __('activity-logs.clear') }}</a>
                                        </div>
                                </form>
                            </div>
                        </div>

                        <!-- Activities Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('activity-logs.id') }}</th>
                                        <th>{{ __('activity-logs.description') }}</th>
                                        <th>{{ __('activity-logs.event') }}</th>
                                        <th>{{ __('activity-logs.causer') }}</th>
                                        <th>{{ __('activity-logs.subject') }}</th>
                                        <th>{{ __('activity-logs.log_name') }}</th>
                                        <th>{{ __('activity-logs.date') }}</th>
                                        <th>{{ __('general.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($activities as $activity)
                                        <tr>
                                            <td>{{ $activity->id }}</td>
                                            <td>{{ $activity->description }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $activity->event == 'created' ? 'success' : ($activity->event == 'updated' ? 'warning' : ($activity->event == 'deleted' ? 'danger' : 'info')) }}">
                                                    {{ ucfirst($activity->event ?? 'custom') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($activity->causer)
                                                    <a
                                                        href="{{ route('activity-logs.user-activities', $activity->causer->id) }}">
                                                        {{ $activity->causer->name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ __('activity-logs.system') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($activity->subject)
                                                    <a
                                                        href="{{ route('activity-logs.subject-activities', [class_basename($activity->subject), $activity->subject->id]) }}">
                                                        {{ class_basename($activity->subject) }}
                                                        #{{ $activity->subject->id }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($activity->log_name)
                                                    <span class="badge badge-secondary">{{ $activity->log_name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
                                            @can('activity-logs-view')
                                                <td>
                                                    <a href="{{ route('activity-logs.show', $activity) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> {{ __('activity-logs.view') }}
                                                    </a>
                                                </td>
                                            @endcan

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                {{ __('activity-logs.no_activities_found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $activities->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Auto-submit form when filters change
            $('#log_name, #event, #subject_type').change(function() {
                $(this).closest('form').submit();
            });
        });
    </script>
@endpush
