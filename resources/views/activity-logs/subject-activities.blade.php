@extends('layouts.app')

@section('title', __('activity-logs.activities') . ' - ' . class_basename($subject))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i> 
                        {{ __('activity-logs.activities') }} {{ __('activity-logs.for') }} {{ class_basename($subject) }} #{{ $subject->id }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('activity-logs.back_to_all_activities') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Subject Info -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-file-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ class_basename($subject) }} #{{ $subject->id }}</h6>
                                        <p class="mb-0">
                                            @if(method_exists($subject, 'name'))
                                                Name: {{ $subject->name }}
                                            @elseif(method_exists($subject, 'title'))
                                                Title: {{ $subject->title }}
                                            @elseif(method_exists($subject, 'description'))
                                                Description: {{ Str::limit($subject->description, 100) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('activity-logs.subject-activities', [class_basename($subject), $subject->id]) }}" class="form-inline">
                                <div class="form-group mr-2">
                                    <label for="log_name" class="mr-2">{{ __('activity-logs.log_name') }}:</label>
                                    <select name="log_name" id="log_name" class="form-control form-control-sm">
                                        <option value="">{{ __('activity-logs.all_logs') }}</option>
                                        @foreach($activities->pluck('log_name')->filter()->unique() as $logName)
                                            <option value="{{ $logName }}" {{ request('log_name') == $logName ? 'selected' : '' }}>
                                                {{ $logName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group mr-2">
                                    <button type="submit" class="btn btn-primary btn-sm">{{ __('activity-logs.filter') }}</button>
                                    <a href="{{ route('activity-logs.subject-activities', [class_basename($subject), $subject->id]) }}" class="btn btn-secondary btn-sm">{{ __('activity-logs.clear') }}</a>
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
                                            <span class="badge badge-{{ $activity->event == 'created' ? 'success' : ($activity->event == 'updated' ? 'warning' : ($activity->event == 'deleted' ? 'danger' : 'info')) }}">
                                                {{ ucfirst($activity->event ?? 'custom') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($activity->causer)
                                                <a href="{{ route('activity-logs.user-activities', $activity->causer->id) }}">
                                                    {{ $activity->causer->name }}
                                                </a>
                                            @else
                                                <span class="text-muted">System</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($activity->log_name)
                                                <span class="badge badge-secondary">{{ $activity->log_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td>
                                            <a href="{{ route('activity-logs.show', $activity) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> {{ __('activity-logs.view') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">{{ __('activity-logs.no_activities_for_subject') }} {{ class_basename($subject) }}.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="alert alert-light">
                                <strong>{{ __('activity-logs.summary') }}:</strong> 
                                {{ $activities->count() }} {{ __('activity-logs.activities_found') }} {{ __('activity-logs.for') }} {{ class_basename($subject) }} #{{ $subject->id }}
                                @if(request('log_name'))
                                    {{ __('activity-logs.in_log') }} "{{ request('log_name') }}"
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timeline View -->
                    @if($activities->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>{{ __('activity-logs.timeline_view') }}</h5>
                            <div class="timeline">
                                @foreach($activities as $activity)
                                    <div class="time-label">
                                        <span class="bg-{{ $activity->event == 'created' ? 'success' : ($activity->event == 'updated' ? 'warning' : ($activity->event == 'deleted' ? 'danger' : 'info')) }}">
                                            {{ $activity->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                    <div>
                                        <i class="fas fa-{{ $activity->event == 'created' ? 'plus' : ($activity->event == 'updated' ? 'edit' : ($activity->event == 'deleted' ? 'trash' : 'info')) }} bg-{{ $activity->event == 'created' ? 'success' : ($activity->event == 'updated' ? 'warning' : ($activity->event == 'deleted' ? 'danger' : 'info')) }}"></i>
                                        <div class="timeline-item">
                                            <span class="time">
                                                <i class="fas fa-clock"></i> {{ $activity->created_at->format('H:i') }}
                                            </span>
                                            <h3 class="timeline-header">
                                                @if($activity->causer)
                                                    <a href="{{ route('activity-logs.user-activities', $activity->causer->id) }}">{{ $activity->causer->name }}</a>
                                                @else
                                                    System
                                                @endif
                                                {{ strtolower($activity->description) }}
                                            </h3>
                                            <div class="timeline-body">
                                                {{ $activity->description }}
                                                @if($activity->properties && count($activity->properties) > 0)
                                                    <br><small class="text-muted">Properties: {{ count($activity->properties) }} items</small>
                                                @endif
                                            </div>
                                            <div class="timeline-footer">
                                                <a href="{{ route('activity-logs.show', $activity) }}" class="btn btn-xs btn-info">
                                                    <i class="fas fa-eye"></i> {{ __('activity-logs.view_details') }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form when log name changes
    $('#log_name').change(function() {
        $(this).closest('form').submit();
    });
});
</script>
@endpush
