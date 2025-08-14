@extends('layouts.app')

@section('title', __('general.edit_employee'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> {{ __('general.edit_employee') }}: {{ $employee->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.employee_name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.position') }}</label>
                    <input type="text" name="position" class="form-control" value="{{ $employee->position }}" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ $employee->email }}">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.project') }}</label>
                    <select name="project_id" class="form-control" required>
                        <option value="">{{ __('general.select_project') }}</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $employee->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection