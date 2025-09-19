@extends('layouts.app')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">
            {{ __('general.dashboard') }}
        </a>
    </li>

@endsection
@section('title', __('general.work_items_management'))

@section('content')
    <div class=" m-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('general.work_items_list') }}</h5>
        @can('items-create')
            <a href="{{ route('work-items.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('general.new_work_item') }}
            </a>
        @endcan

    </div>
    <div class="card ">

        <div class="card-body">
            <div class="table-responsive">
                <table id="myTable" class="table table-striped mb-0 w-100" style="min-width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('general.item_name') }}</th>
                            <th>{{ __('general.unit_of_measurement') }}</th>
                            <th>{{ __('general.expected_quantity_per_day') }}</th>
                            <th>{{ __('general.description') }}</th>
                            @canany(['items-edit', 'items-delete'])
                                <th>{{ __('general.actions') }}</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workItems as $workItem)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $workItem->name }}</td>
                                <td>{{ $workItem->unit }}</td>
                                <td>{{ $workItem->expected_quantity_per_day }}</td>

                                <td>{{ Str::limit($workItem->description, 50) }}</td>
                                @canany(['items-edit', 'items-delete'])
                                    <td>
                                        @can('items-edit')
                                            <a href="{{ route('work-items.edit', $workItem) }}"
                                                class="btn btn-success btn-sm  btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('items-delete')
                                            <form action="{{ route('work-items.destroy', $workItem) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('{{ __('general.are_you_sure') }}')">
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
