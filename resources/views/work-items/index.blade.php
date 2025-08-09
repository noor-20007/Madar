@extends('layouts.app')

@section('title', __('general.work_items_management'))

@section('content')
<div class=" m-3 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">{{ __('general.work_items_list') }}</h5>
    <a href="{{ route('work-items.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> {{ __('general.new_work_item') }}
    </a>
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
                        <th>{{ __('general.description') }}</th>
                        <th>{{ __('general.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($workItems as $workItem)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $workItem->name }}</td>
                        <td>{{ $workItem->unit }}</td>
                        <td>{{ Str::limit($workItem->description, 50) }}</td>
                        <td>
                            <a href="{{ route('work-items.edit', $workItem) }}" class="btn btn-success btn-sm  btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('work-items.destroy', $workItem) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('general.are_you_sure') }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection