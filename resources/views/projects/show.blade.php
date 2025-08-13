@extends('layouts.app')

@section('title', __('general.project_details'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('general.project') }}: {{ $project->name }}</h5>
        <!-- <span class="badge bg-light text-dark">
            الحالة: {{ $project->status == 'active' ? 'نشط' : ($project->status == 'completed' ? 'مكتمل' : 'معلق') }}
        </span> -->
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i> {{ __('general.project_information') }}</h6>
                    </div>
                    <div class="card-body">
                <p>{{ $project->description }}</p>
                        <div class="mt-3">
                            <span class="d-block"><strong>{{ __('general.start_date') }}:</strong> {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : __('general.not_specified') }}</span>
                            <span class="d-block"><strong>{{ __('general.end_date') }}:</strong> {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : __('general.not_specified') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-user me-2"></i> {{ __('general.client_information') }}</h6>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>{{ __('general.client_name') }}:</strong> {{ $project->client->name }}<br>
                            <strong>{{ __('general.contact_person') }}:</strong> {{ $project->client->contact_person }}<br>
                            <strong>{{ __('general.phone') }}:</strong> {{ $project->client->phone }}<br>
                            <strong>{{ __('general.email') }}:</strong> {{ $project->client->email }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.work_items_details') }}</h6>
            </div>
            <div class="card-body p-0">
        <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th rowspan="2">#</th>
                                <th rowspan="2">{{ __('general.work_item') }}</th>
                                <th rowspan="2">{{ __('general.total_quantity') }}</th>
                                <th rowspan="2">{{ __('general.unit') }}</th>
                                <th colspan="2">{{ __('general.previous') }}</th>
                                <th colspan="2">{{ __('general.today') }}</th>
                                <th colspan="2">{{ __('general.total') }}</th>
                                <th colspan="2">{{ __('general.remaining') }}</th>
                                <th>{{ __('general.end_date') }}</th>
                    </tr>
                    <tr>
                                <th>{{ __('general.quantity') }}</th>
                                <th>{{ __('general.percentage') }}</th>
                                <th>{{ __('general.quantity') }}</th>
                                <th>{{ __('general.percentage') }}</th>
                                <th>{{ __('general.quantity') }}</th>
                                <th>{{ __('general.percentage') }}</th>
                                <th>{{ __('general.quantity') }}</th>
                                <th>{{ __('general.percentage') }}</th>
                                <th> </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->items as $index => $item)
                            @php
                                $todayProgress = $item->dailyProgress
                                    ->where('progress_date', \Carbon\Carbon::today()->toDateString())
                                    ->sum('quantity');
                                
                                $todayPercentage = $item->total_quantity > 0 
                                    ? ($todayProgress / $item->total_quantity) * 100 
                                    : 0;
                            @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $item->workItem->name }}</td>
                        <td>{{ number_format($item->total_quantity) }}</td>
                        <td>{{ $item->workItem->unit }}</td>
                                <td>{{ number_format($item->completed_quantity - $todayProgress) }}</td>
                                <td>{{ number_format(($item->completed_quantity - $todayProgress) / $item->total_quantity * 100, 2) }}%</td>
                                <td>{{ number_format($todayProgress) }}</td>
                                <td>{{ number_format($todayPercentage, 2) }}%</td>
                        <td>{{ number_format($item->completed_quantity) }}</td>
                        <td>{{ number_format($item->completion_percentage, 2) }}%</td>
                        <td>{{ number_format($item->remaining_quantity) }}</td>
                        <td>{{ number_format(100 - $item->completion_percentage, 2) }}%</td>
                                <td>{{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('Y-m-d') : __('general.not_specified') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i> {{__('general.daily_progress_record')}}</h6>
                </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>{{__('general.date')}}</th>
                                <th>{{__('general.contact_person')}}</th>
                                <th>{{__('general.work_item')}}</th>
                                <th>{{__('general.quantity')}}</th>
                                <th> {{__('general.percentage')}}</th>
                                <th>{{__('general.notes')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->dailyProgress->sortByDesc('progress_date') as $progress)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($progress->progress_date)->format('Y-m-d') }}</td>
                                <td>{{ $progress->employee->name }}</td>
                                <td>{{ $progress->projectItem->workItem->name }}</td>
                                <td>{{ number_format($progress->quantity) }}</td>
                                <td>{{ number_format(($progress->quantity / $progress->projectItem->total_quantity) * 100, 2) }}%</td>
                                <td>{{ $progress->notes }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            </div>
    </div>
</div>
@endsection