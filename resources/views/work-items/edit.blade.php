@extends('layouts.app')

@section('title', __('general.edit_work_item'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.edit_work_item') }}: {{ $workItem->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('work-items.update', $workItem) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.item_name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ $workItem->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.unit_of_measurement') }}</label>
                    {{-- <select name="unit" class="form-select" required>
                        <option value="NOS" {{ $workItem->unit == 'NOS' ? 'selected' : '' }}>{{ __('general.nos') }}</option>
                        <option value="M3" {{ $workItem->unit == 'M3' ? 'selected' : '' }}>{{ __('general.m3') }}</option>
                        <option value="TCM" {{ $workItem->unit == 'TCM' ? 'selected' : '' }}>{{ __('general.tcm') }}</option>
                        <option value="Liter" {{ $workItem->unit == 'Liter' ? 'selected' : '' }}>{{ __('general.liter') }}</option>
                        <option value="Meter" {{ $workItem->unit == 'Meter' ? 'selected' : '' }}>{{ __('general.meter') }}</option>
                    </select> --}}
                    <input type="text" name="unit" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">{{ __('general.description') }}</label>
                <textarea name="description" class="form-control" rows="3">{{ $workItem->description }}</textarea>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                </button>
                <a href="{{ route('work-items.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection