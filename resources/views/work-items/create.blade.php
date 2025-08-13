@extends('layouts.app')

@section('title', __('general.add_new_work_item'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i> {{ __('general.add_new_work_item') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('work-items.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.item_name') }}</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.unit_of_measurement') }}</label>
                    {{-- <select name="unit" class="form-select" required>
                        <option value="">{{ __('general.select_unit') }}</option>
                        <option value="NOS">{{ __('general.nos') }}</option>
                        <option value="M3">{{ __('general.m3') }}</option>
                        <option value="TCM">{{ __('general.tcm') }}</option>
                        <option value="Liter">{{ __('general.liter') }}</option>
                        <option value="Meter">{{ __('general.meter') }}</option>
                    </select> --}}
                    <input type="text" name="unit" class="form-control" required>

                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">{{ __('general.description') }}</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save') }}
                </button>
                <a href="{{ route('work-items.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection