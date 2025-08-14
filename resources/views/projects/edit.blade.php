@extends('layouts.app')

@section('title', __('general.edit_project'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">{{ __('general.edit_project') }}: {{ $project->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            @include('projects._form')
            
                <div class="mb-3">
                    <label for="working_zone" class="form-label">{{ __('general.working_zone') }}</label>
                    <input type="text" class="form-control" id="working_zone" name="working_zone" value="{{ old('working_zone', $project->working_zone) }}" required>
                </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                </button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
                <div class="mb-3">
                    <label for="employees" class="form-label">{{ __('general.employees') }}</label>
                    <select name="employees[]" id="employees" class="form-control" multiple required>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ in_array($employee->id, $project->employees->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
        </form>
    </div>
</div>
@endsection