@extends('layouts.app')

@section('title', __('activity-logs.activity_log'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('activity-logs.activity_log') }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('activity-logs.back_to_list') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">{{ __('activity-logs.id') }}:</th>
                                    <td>{{ $activity->id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.description') }}:</th>
                                    <td>{{ $activity->description }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.event') }}:</th>
                                    <td>
                                        <span class="badge badge-{{ $activity->event == 'created' ? 'success' : ($activity->event == 'updated' ? 'warning' : ($activity->event == 'deleted' ? 'danger' : 'info')) }}">
                                            {{ ucfirst($activity->event ?? 'custom') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.log_name') }}:</th>
                                    <td>
                                        @if($activity->log_name)
                                            <span class="badge badge-secondary">{{ $activity->log_name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.created_at') }}:</th>
                                    <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.updated_at') }}:</th>
                                    <td>{{ $activity->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">{{ __('activity-logs.causer') }}:</th>
                                    <td>
                                        @if($activity->causer)
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $activity->causer->name }}</strong><br>
                                                    <small class="text-muted">{{ $activity->causer->email }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">{{ __('activity-logs.system') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('activity-logs.subject') }}:</th>
                                    <td>
                                        @if($activity->subject)
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <i class="fas fa-file-alt fa-2x text-info"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ class_basename($activity->subject) }}</strong><br>
                                                    <small class="text-muted">ID: {{ $activity->subject->id }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($activity->batch_uuid)
                                <tr>
                                    <th>{{ __('activity-logs.batch_uuid') }}:</th>
                                    <td><code>{{ $activity->batch_uuid }}</code></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($activity->properties && count($activity->properties) > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>{{ __('activity-logs.properties') }}</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>{{ __('activity-logs.property') }}</th>
                                            <th>{{ __('activity-logs.value') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($activity->properties as $key => $value)
                                            <tr>
                                                <td><strong>{{ $key }}</strong></td>
                                                <td>
                                                    @if(is_array($value))
                                                        <pre class="mb-0"><code>{{ json_encode($value, JSON_PRETTY_PRINT) }}</code></pre>
                                                    @elseif(is_bool($value))
                                                        <span class="badge badge-{{ $value ? 'success' : 'danger' }}">
                                                            {{ $value ? 'True' : 'False' }}
                                                        </span>
                                                    @elseif(is_null($value))
                                                        <span class="text-muted">null</span>
                                                    @else
                                                        {{ $value }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($activity->subject)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>{{ __('activity-logs.related_activities') }} {{ class_basename($activity->subject) }}</h5>
                            <a href="{{ route('activity-logs.subject-activities', [class_basename($activity->subject), $activity->subject->id]) }}" 
                               class="btn btn-info btn-sm">
                                <i class="fas fa-history"></i> {{ __('activity-logs.view_all_activities_for') }} {{ class_basename($activity->subject) }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($activity->causer)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>{{ __('activity-logs.related_activities') }} {{ __('activity-logs.causer') }}</h5>
                            <a href="{{ route('activity-logs.user-activities', $activity->causer->id) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-user-clock"></i> {{ __('activity-logs.view_all_activities_by') }} {{ $activity->causer->name }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
